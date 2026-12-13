<?php

namespace App\Http\Controllers;

use App\Events\PaymentCompleted;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\StripeEvent;
use App\Models\User;
use App\Services\ReferralCreditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $secret = Setting::get('stripe_webhook_secret', config('cashier.webhook.secret'));

        if (!$secret || str_starts_with($secret, 'whsec_YOUR_')) {
            Log::error('Stripe webhook secret is not configured or still set to placeholder.');
            return response()->json(['error' => 'Webhook secret not configured'], 500);
        }

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature'),
                $secret
            );
            $payload = $event->toArray();
        } catch (\Exception $e) {
            Log::error('Stripe webhook signature verification failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $eventId = $payload['id'] ?? null;
        $eventType = $payload['type'] ?? null;

        if (!$eventId || !$eventType) {
            return response()->json(['error' => 'Invalid event payload'], 400);
        }

        if (StripeEvent::where('stripe_event_id', $eventId)->exists()) {
            Log::info("Stripe event already processed (idempotent skip)", [
                'event_id' => $eventId,
                'type' => $eventType,
            ]);
            return response()->json(['status' => 'already_processed']);
        }

        StripeEvent::create([
            'stripe_event_id' => $eventId,
            'type' => $eventType,
        ]);

        match ($eventType) {
            'checkout.session.completed' => $this->handleCheckoutCompleted($payload),
            'invoice.created' => $this->handleInvoiceCreated($payload),
            'invoice.paid' => $this->handleInvoicePaid($payload),
            'invoice.payment_failed' => $this->handlePaymentFailed($payload),
            'customer.subscription.updated' => $this->handleSubscriptionUpdated($payload),
            'customer.subscription.deleted' => $this->handleSubscriptionDeleted($payload),
            default => Log::info("Unhandled Stripe event type: {$eventType}"),
        };

        return response()->json(['status' => 'ok']);
    }

    protected function handleCheckoutCompleted($payload)
    {
        $sessionId = $payload['data']['object']['id'];

        $payments = Payment::where('stripe_payment_intent_id', $sessionId)
            ->where('status', Payment::STATUS_PENDING)
            ->get();

        if ($payments->isEmpty()) {
            Log::info('Webhook: no pending payments found for session', ['session_id' => $sessionId]);
            return;
        }

        foreach ($payments as $payment) {
            $payment->update([
                'invoice_number' => $payment->invoice_number ?? Payment::generateInvoiceNumber(),
                'status' => Payment::STATUS_COMPLETED,
                'paid_at' => now(),
            ]);
            event(new PaymentCompleted($payment));
        }
    }

    protected function handleInvoicePaid($payload)
    {
        $invoice = $payload['data']['object'];
        $customerId = $invoice['customer'] ?? null;
        $paymentIntent = $invoice['payment_intent'] ?? null;

        if ($paymentIntent) {
            $existing = Payment::where('stripe_payment_intent_id', $paymentIntent)
                ->where('type', Payment::TYPE_MAINTENANCE)
                ->where('status', Payment::STATUS_COMPLETED)
                ->exists();

            if ($existing) {
                Log::info('Invoice already recorded (idempotent skip)', [
                    'payment_intent' => $paymentIntent,
                ]);
                return;
            }
        }

        $user = User::where('stripe_id', $customerId)->first();

        if ($user) {
            $payment = Payment::create([
                'user_id' => $user->id,
                'stripe_payment_intent_id' => $paymentIntent,
                'invoice_number' => Payment::generateInvoiceNumber(),
                'amount' => $invoice['amount_paid'] ?? 0,
                'type' => Payment::TYPE_MAINTENANCE,
                'status' => Payment::STATUS_COMPLETED,
                'paid_at' => now(),
            ]);

            app(ReferralCreditService::class)->finalizeInvoiceUsages($user, $payment);
        }
    }

    protected function handleInvoiceCreated($payload)
    {
        $invoice = $payload['data']['object'] ?? [];
        $customerId = $invoice['customer'] ?? null;

        if (empty($invoice['subscription']) || !$customerId) {
            return;
        }

        $user = User::where('stripe_id', $customerId)->first();

        if (!$user) {
            return;
        }

        app(ReferralCreditService::class)->applyToInvoice($user, $invoice);
    }

    protected function handlePaymentFailed($payload)
    {
        $invoice = $payload['data']['object'];
        $customerId = $invoice['customer'] ?? null;
        $paymentIntent = $invoice['payment_intent'] ?? null;

        if ($paymentIntent) {
            $existing = Payment::where('stripe_payment_intent_id', $paymentIntent)
                ->where('type', Payment::TYPE_MAINTENANCE)
                ->where('status', Payment::STATUS_FAILED)
                ->exists();

            if ($existing) {
                return;
            }
        }

        $user = User::where('stripe_id', $customerId)->first();

        if ($user) {
            Payment::create([
                'user_id' => $user->id,
                'stripe_payment_intent_id' => $paymentIntent,
                'amount' => $invoice['amount_due'] ?? 0,
                'type' => Payment::TYPE_MAINTENANCE,
                'status' => Payment::STATUS_FAILED,
            ]);

            try {
                Mail::raw("Your monthly hosting payment of £" . number_format(($invoice['amount_due'] ?? 0) / 100, 2) . " has failed. Please update your payment method to keep your portfolio online.", function ($m) use ($user) {
                    $m->to($user->email)->subject('Payment Failed - NasHub');
                });
            } catch (\Exception $e) {
                Log::error('Payment failed email error: ' . $e->getMessage(), ['user_id' => $user->id]);
            }
        }
    }

    protected function handleSubscriptionUpdated($payload)
    {
        $subscription = $payload['data']['object'];
        $customerId = $subscription['customer'] ?? null;

        $user = User::where('stripe_id', $customerId)->first();

        if ($user && $user->subscription('default')) {
            $user->subscription('default')->syncStripeRecord();
        }
    }

    protected function handleSubscriptionDeleted($payload)
    {
        $subscription = $payload['data']['object'];
        $customerId = $subscription['customer'] ?? null;

        $user = User::where('stripe_id', $customerId)->first();

        if ($user && $user->subscription('default')) {
            $user->subscription('default')->cancelNow();

            if ($user->profile) {
                $user->profile->update(['status' => 'suspended']);
            }

            try {
                Mail::raw("Your NasHub subscription has been cancelled. Your portfolio will be suspended shortly. To reactivate, please sign up again.", function ($m) use ($user) {
                    $m->to($user->email)->subject('Subscription Cancelled - NasHub');
                });
            } catch (\Exception $e) {
                Log::error('Subscription cancelled email error: ' . $e->getMessage(), ['user_id' => $user->id]);
            }
        }
    }
}

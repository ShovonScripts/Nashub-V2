<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Laravel\Cashier\Cashier;

class StripeService
{
    public function createCheckoutSession(User $user, $amount, $type, $description = '')
    {
        $session = $user->checkout([$type => 1], [
            'success_url' => route('user.payments.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('user.payments.cancel'),
            'metadata' => [
                'user_id' => $user->id,
                'type' => $type,
            ],
        ]);

        Payment::create([
            'user_id' => $user->id,
            'stripe_payment_intent_id' => $session->id,
            'amount' => $amount,
            'type' => $type,
            'status' => 'pending',
        ]);

        return $session;
    }

    public function createSetupFeeCheckout(User $user, $plan = 'subdomain')
    {
        $planPricing = pricing($plan) ?? pricing('subdomain');
        $amount = $planPricing['setup_fee'] ?? 1000;
        $currency = Setting::get('currency', config('nashub.currency'));
        $priceId = config('cashier.named_prices.' . $currency . '_' . $plan . '_setup_fee');

        if (!$priceId) {
            throw new \Exception("No Stripe Price ID configured for '{$currency}_setup_fee'.");
        }

        return $user->checkout([
            $priceId => 1,
        ], [
            'success_url' => route('user.payments.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('user.payments.cancel'),
            'metadata' => [
                'user_id' => $user->id,
                'type' => 'setup_fee',
            ],
        ]);
    }

    public function createMajorUpdateCheckout(User $user)
    {
        $amount = Setting::get('major_update', pricing('major_update'));
        $currency = Setting::get('currency', config('nashub.currency'));
        $priceId = config('cashier.named_prices.' . $currency . '_major_update');

        if (!$priceId) {
            throw new \Exception("No Stripe Price ID configured for '{$currency}_major_update'.");
        }

        return $user->checkout([
            $priceId => 1,
        ], [
            'success_url' => route('user.payments.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('user.payments.cancel'),
            'metadata' => [
                'user_id' => $user->id,
                'type' => 'major_update',
            ],
        ]);
    }

    public function recordPayment($sessionId)
    {
        $payments = Payment::where('stripe_payment_intent_id', $sessionId)
            ->where('status', 'pending')
            ->get();

        if ($payments->isEmpty()) {
            return null;
        }

        foreach ($payments as $payment) {
            $payment->update([
                'invoice_number' => $payment->invoice_number ?? Payment::generateInvoiceNumber(),
                'status' => 'completed',
                'paid_at' => now(),
            ]);
        }

        return $payments->first();
    }
}

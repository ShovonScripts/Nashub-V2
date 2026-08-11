<?php

namespace App\Listeners;

use App\Events\PaymentCompleted;
use App\Models\AddonUser;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HandlePaymentCompleted
{
    public function __construct(private EmailNotificationService $emailService) {}

    public function handle(PaymentCompleted $event): void
    {
        $payment = $event->payment;

        try {
            $this->emailService->notifyUserPaymentConfirmed($payment);
        } catch (\Exception $e) {
            Log::error('Email failed (payment confirmed): ' . $e->getMessage());
        }

        $this->activateAddonPurchases($payment);

        if ($payment->type === 'setup_fee') {
            $user = $payment->user;
            $profile = $user->profile;
            $planType = $profile?->domain_type ?? 'subdomain';
            $pricing = pricing($planType);

            $this->createSubscriptionAfterSetup($user, $planType, $pricing['free_months'] ?? 3);
        }
    }

    private function activateAddonPurchases(Payment $payment): void
    {
        $addonPayments = Payment::where('stripe_payment_intent_id', $payment->stripe_payment_intent_id)
            ->where('type', Payment::TYPE_ADDON_PURCHASE)
            ->where('status', Payment::STATUS_COMPLETED)
            ->get();

        foreach ($addonPayments as $addonPayment) {
            AddonUser::where('payment_id', $addonPayment->id)
                ->whereNull('purchased_at')
                ->update(['purchased_at' => now()]);
        }
    }

    private function createSubscriptionAfterSetup($user, $planType, $freeMonths): void
    {
        DB::transaction(function () use ($user, $planType, $freeMonths) {
            $freshUser = User::lockForUpdate()->find($user->id);

            if (!$freshUser || $freshUser->subscribed('default')) {
                return;
            }

            $currency = Setting::get('currency', config('nashub.currency'));

            $priceId = $planType === 'custom_domain'
                ? config('cashier.named_prices.' . $currency . '_custom_domain_maintenance_fee')
                : config('cashier.named_prices.' . $currency . '_subdomain_maintenance_fee');

            if (!$priceId) {
                Log::warning('No subscription price ID found for plan: ' . $planType);
                return;
            }

            try {
                if (!$freshUser->stripe_id) {
                    $freshUser->createAsStripeCustomer();
                }

                $freshUser->newSubscription('default', $priceId)
                    ->trialDays($freeMonths * 30)
                    ->create();

                Log::info('Subscription created for user ' . $user->id . ' with ' . $freeMonths . ' month trial.');
            } catch (\Exception $e) {
                Log::error('Failed to create subscription: ' . $e->getMessage());
            }
        });
    }
}

<?php

namespace App\Actions\Payment;

use App\Models\Payment;
use App\Models\Setting;
use App\Services\CouponService;

class MaintenanceCheckoutAction
{
    use AppliesCoupon;

    public function __construct(
        protected CouponService $couponService,
    ) {}

    public function execute($user, string $plan, string $maintenanceType = 'monthly', ?string $couponCode = null): CheckoutResult
    {
        $currency = Setting::get('currency', config('nashub.currency'));
        $pricing = pricing($plan) ?? pricing('subdomain');

        $priceKey = $plan . '_maintenance_fee';
        if ($maintenanceType === 'yearly' && $plan === 'custom_domain') {
            $priceKey = $plan . '_maintenance_fee_yearly';
        }

        $namedPriceKey = $currency . '_' . $priceKey;
        $priceId = config('cashier.named_prices.' . $namedPriceKey);

        if (!$priceId) {
            return CheckoutResult::error("No Stripe Price ID configured for '" . $namedPriceKey . "'.");
        }

        $amount = ($maintenanceType === 'yearly' && $plan === 'custom_domain')
            ? ($pricing['maintenance_fee_yearly'] ?? $pricing['maintenance_fee'])
            : $pricing['maintenance_fee'];

        $paymentsData = [
            ['amount' => $amount, 'type' => Payment::TYPE_MAINTENANCE, 'plan_type' => $plan],
        ];

        $result = new CheckoutResult(
            items: [$priceId => 1],
            paymentsData: $paymentsData,
            metadata: [
                'user_id' => $user->id,
                'type' => Payment::TYPE_MAINTENANCE,
                'plan' => $plan,
                'maintenance_type' => $maintenanceType,
            ],
            originalAmount: $amount,
            finalAmount: $amount,
        );

        if ($couponCode) {
            $this->applyCouponToResult($result, $couponCode, Payment::TYPE_MAINTENANCE, $plan);
        }

        return $result;
    }

}

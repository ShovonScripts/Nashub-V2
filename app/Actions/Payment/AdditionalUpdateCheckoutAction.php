<?php

namespace App\Actions\Payment;

use App\Models\Payment;
use App\Models\Setting;
use App\Services\CouponService;

class AdditionalUpdateCheckoutAction
{
    use AppliesCoupon;

    public function __construct(
        protected CouponService $couponService,
    ) {}

    public function execute($user, string $plan, ?int $updateRequestId = null, ?string $couponCode = null): CheckoutResult
    {
        $currency = Setting::get('currency', config('nashub.currency'));
        $pricing = pricing($plan) ?? pricing('subdomain');

        $priceKey = 'additional_update';
        $namedPriceKey = $currency . '_' . $priceKey;
        $priceId = config('cashier.named_prices.' . $namedPriceKey);

        if (!$priceId) {
            return CheckoutResult::error("No Stripe Price ID configured for '" . $namedPriceKey . "'.");
        }

        $amount = $pricing['additional_cost'] ?? 500;

        $paymentsData = [
            [
                'amount' => $amount,
                'type' => Payment::TYPE_ADDITIONAL_UPDATE,
                'plan_type' => $plan,
                'update_request_id' => $updateRequestId,
            ],
        ];

        $result = new CheckoutResult(
            items: [$priceId => 1],
            paymentsData: $paymentsData,
            metadata: [
                'user_id' => $user->id,
                'type' => Payment::TYPE_ADDITIONAL_UPDATE,
                'plan' => $plan,
            ],
            originalAmount: $amount,
            finalAmount: $amount,
        );

        if ($couponCode) {
            $this->applyCouponToResult($result, $couponCode, Payment::TYPE_ADDITIONAL_UPDATE, $plan);
        }

        return $result;
    }

}

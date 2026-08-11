<?php

namespace App\Actions\Payment;

use App\Models\Payment;
use App\Models\Setting;
use App\Services\CouponService;

class SetupFeeCheckoutAction
{
    use ResolvesAddons;
    use AppliesCoupon;

    public function __construct(
        protected CouponService $couponService,
    ) {}

    public function execute($user, string $plan, array $addonIds = [], ?string $couponCode = null): CheckoutResult
    {
        $existingSetup = Payment::where('user_id', $user->id)
            ->where('type', Payment::TYPE_SETUP_FEE)
            ->where('status', Payment::STATUS_COMPLETED)
            ->exists();

        if ($existingSetup) {
            return CheckoutResult::error('Setup fee has already been paid. You cannot pay the setup fee again.');
        }

        $currency = Setting::get('currency', config('nashub.currency'));
        $pricing = pricing($plan) ?? pricing('subdomain');

        $setupPriceKey = $currency . '_' . $plan . '_setup_fee';
        $setupPriceId = config('cashier.named_prices.' . $setupPriceKey);

        if (!$setupPriceId) {
            return CheckoutResult::error("No Stripe Price ID configured for '" . $setupPriceKey . "'.");
        }

        $items = [$setupPriceId => 1];
        $paymentsData = [
            ['amount' => $pricing['setup_fee'], 'type' => Payment::TYPE_SETUP_FEE, 'plan_type' => $plan],
        ];
        $metadata = ['user_id' => $user->id, 'type' => Payment::TYPE_SETUP_FEE, 'plan' => $plan];
        $freeAddons = [];

        if (!empty($addonIds)) {
            $paidAddonEntries = $this->resolvePaidAddons($user, $addonIds, $freeAddons);
            $this->applyAddonLineItems($paidAddonEntries, $items, $paymentsData);
        }

        $originalAmount = collect($paymentsData)->sum('amount');

        $result = new CheckoutResult(
            items: $items,
            paymentsData: $paymentsData,
            metadata: $metadata,
            freeAddons: $freeAddons,
            originalAmount: $originalAmount,
            finalAmount: $originalAmount,
        );

        if ($couponCode) {
            $this->applyCouponToResult($result, $couponCode, Payment::TYPE_SETUP_FEE, $plan);
        }

        return $result;
    }

}

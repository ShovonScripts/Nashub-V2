<?php

namespace App\Actions\Payment;

use App\Models\Payment;
use App\Services\CouponService;

class AddonPurchaseCheckoutAction
{
    use ResolvesAddons;
    use AppliesCoupon;

    public function __construct(
        protected CouponService $couponService,
    ) {}

    public function execute($user, array $addonIds, ?string $couponCode = null): CheckoutResult
    {
        if (empty($addonIds)) {
            return CheckoutResult::error('No add-ons selected.');
        }

        $hasPackage = Payment::where('user_id', $user->id)
            ->where('type', Payment::TYPE_SETUP_FEE)
            ->where('status', Payment::STATUS_COMPLETED)
            ->exists();

        if (!$hasPackage) {
            return CheckoutResult::error(
                'You must purchase a package before buying add-ons.',
                'user.packages.choose'
            );
        }

        $items = [];
        $paymentsData = [];
        $freeAddons = [];
        $metadata = ['user_id' => $user->id, 'type' => Payment::TYPE_ADDON_PURCHASE];

        $paidAddonEntries = $this->resolvePaidAddons($user, $addonIds, $freeAddons);
        $this->applyAddonLineItems($paidAddonEntries, $items, $paymentsData);

        $originalAmount = collect($paymentsData)->sum('amount');

        $result = new CheckoutResult(
            items: $items,
            paymentsData: $paymentsData,
            metadata: $metadata,
            freeAddons: $freeAddons,
            originalAmount: $originalAmount,
            finalAmount: $originalAmount,
        );

        $plan = $user->profile?->domain_type;

        if ($couponCode) {
            $this->applyCouponToResult($result, $couponCode, Payment::TYPE_ADDON_PURCHASE, $plan);
        }

        return $result;
    }

}

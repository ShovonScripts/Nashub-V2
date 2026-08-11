<?php

namespace App\Services;

use App\Models\Coupon;

class CouponService
{
    public function validate(string $code, string $paymentType, int $amount, ?string $plan = null): Coupon
    {
        $coupon = Coupon::where('code', strtoupper($code))->first();

        if (!$coupon) {
            throw new \InvalidArgumentException('Invalid coupon code.');
        }

        if (!$coupon->is_active) {
            throw new \InvalidArgumentException('This coupon is no longer active.');
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            throw new \InvalidArgumentException('This coupon has expired.');
        }

        if ($coupon->max_uses && $coupon->used_count >= $coupon->max_uses) {
            throw new \InvalidArgumentException('This coupon has reached its maximum usage limit.');
        }

        $assignedTypes = $coupon->paymentTypePivots()->pluck('payment_type')->toArray();
        if (!empty($assignedTypes) && !in_array($paymentType, $assignedTypes, true)) {
            throw new \InvalidArgumentException(
                "This coupon is not valid for {$paymentType}. It can only be used for: " . implode(', ', $assignedTypes) . '.'
            );
        }

        if ($plan) {
            $assignedDomains = $coupon->domainTypePivots()->pluck('domain_type')->toArray();
            if (!empty($assignedDomains) && !in_array($plan, $assignedDomains, true)) {
                throw new \InvalidArgumentException('This coupon is not applicable for the selected domain type.');
            }
        }

        if ($coupon->min_amount && $amount < $coupon->min_amount) {
            $formattedMin = '£' . number_format($coupon->min_amount / 100, 2);
            throw new \InvalidArgumentException("Minimum purchase amount of {$formattedMin} is required for this coupon.");
        }

        return $coupon;
    }

    public function calculateDiscount(Coupon $coupon, int $amount): int
    {
        $discount = (int) round($amount * $coupon->discount_percent / 100);

        return min($discount, $amount);
    }

    public function applyCoupon(string $code, string $paymentType, int $amount, ?string $plan = null): array
    {
        $coupon = $this->validate($code, $paymentType, $amount, $plan);

        $discountAmount = $this->calculateDiscount($coupon, $amount);
        $finalAmount = max(0, $amount - $discountAmount);

        return [
            'coupon' => $coupon,
            'coupon_id' => $coupon->id,
            'original_amount' => $amount,
            'discount_amount' => $discountAmount,
            'final_amount' => $finalAmount,
        ];
    }
}

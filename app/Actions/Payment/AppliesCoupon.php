<?php

namespace App\Actions\Payment;

trait AppliesCoupon
{
    protected function applyCouponToResult(CheckoutResult $result, string $couponCode, string $paymentType, ?string $plan = null): void
    {
        $applied = $this->couponService->applyCoupon($couponCode, $paymentType, $result->originalAmount, $plan);

        $result->couponId = $applied['coupon_id'];
        $result->couponCode = $couponCode;
        $result->discountAmount = $applied['discount_amount'];
        $result->finalAmount = $applied['final_amount'];

        foreach ($result->paymentsData as &$data) {
            $data['coupon_id'] = $applied['coupon_id'];
            $data['original_amount'] = $data['amount'];
            $data['discount_amount'] = $result->originalAmount > 0
                ? (int) round($data['amount'] * $applied['discount_amount'] / $result->originalAmount)
                : 0;
            $data['final_amount'] = $data['amount'] - $data['discount_amount'];
        }
        unset($data);
    }
}

<?php

namespace App\Listeners;

use App\Events\PaymentCompleted;
use App\Models\Coupon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IncrementCouponUsage
{
    public function handle(PaymentCompleted $event): void
    {
        $payment = $event->payment;

        if (!$payment->coupon_id) {
            return;
        }

        try {
            DB::transaction(function () use ($payment) {
                $coupon = Coupon::where('id', $payment->coupon_id)->lockForUpdate()->first();

                if (!$coupon) {
                    return;
                }

                if ($coupon->max_uses && $coupon->used_count >= $coupon->max_uses) {
                    Log::warning('Coupon usage not incremented — max uses already reached', [
                        'coupon_id' => $coupon->id,
                        'payment_id' => $payment->id,
                    ]);
                    return;
                }

                $coupon->increment('used_count');
            });
        } catch (\Exception $e) {
            Log::error('Failed to increment coupon usage: ' . $e->getMessage(), [
                'coupon_id' => $payment->coupon_id,
                'payment_id' => $payment->id,
            ]);
        }
    }
}

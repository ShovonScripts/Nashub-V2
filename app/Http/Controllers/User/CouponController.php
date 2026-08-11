<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\CouponService;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function __construct(
        protected CouponService $couponService,
    ) {}

    public function validate(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'type' => 'required|string|in:setup_fee,maintenance,addon_purchase,additional_update',
            'amount' => 'required|integer|min:0',
            'plan' => 'nullable|string|in:subdomain,custom_domain',
        ]);

        try {
            $result = $this->couponService->applyCoupon(
                $request->input('code'),
                $request->input('type'),
                $request->input('amount'),
                $request->input('plan')
            );

            return response()->json([
                'valid' => true,
                'coupon' => [
                    'code' => $result['coupon']->code,
                    'discount_percent' => $result['coupon']->discount_percent,
                    'discount_amount' => $result['discount_amount'],
                    'final_amount' => $result['final_amount'],
                ],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'valid' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}

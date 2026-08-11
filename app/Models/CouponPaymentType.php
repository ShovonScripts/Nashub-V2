<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CouponPaymentType extends Pivot
{
    public $timestamps = false;

    protected $table = 'coupon_payment_types';

    protected $fillable = [
        'coupon_id',
        'payment_type',
    ];
}

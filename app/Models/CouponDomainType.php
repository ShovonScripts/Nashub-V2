<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CouponDomainType extends Pivot
{
    public $timestamps = false;

    protected $table = 'coupon_domain_types';

    protected $fillable = [
        'coupon_id',
        'domain_type',
    ];
}

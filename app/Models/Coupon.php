<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'discount_percent',
        'min_amount',
        'expires_at',
        'max_uses',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'discount_percent' => 'integer',
        'min_amount' => 'integer',
        'max_uses' => 'integer',
        'used_count' => 'integer',
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function paymentTypePivots()
    {
        return $this->hasMany(CouponPaymentType::class, 'coupon_id');
    }

    public function domainTypePivots()
    {
        return $this->hasMany(CouponDomainType::class, 'coupon_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function isValidFor(string $paymentType, int $amount = 0): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return false;
        }

        if ($this->min_amount && $amount > 0 && $amount < $this->min_amount) {
            return false;
        }

        return true;
    }
}

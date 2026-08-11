<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $id
 * @property int $user_id
 * @property int $addon_id
 * @property int|null $payment_id
 * @property int $price_paid
 * @property \Illuminate\Support\Carbon|null $purchased_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Addon $addon
 * @property-read \App\Models\Payment|null $payment
 */
class AddonUser extends Pivot
{
    protected $table = 'addon_user';

    protected $fillable = [
        'user_id',
        'addon_id',
        'payment_id',
        'price_paid',
        'purchased_at',
    ];

    protected $casts = [
        'price_paid' => 'integer',
        'purchased_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function addon()
    {
        return $this->belongsTo(Addon::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
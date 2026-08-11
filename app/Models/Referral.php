<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $referrer_user_id
 * @property int|null $referred_user_id
 * @property string $referral_code
 * @property string $status
 * @property int|null $reward_amount
 * @property \Illuminate\Support\Carbon|null $hold_until
 * @property \Illuminate\Support\Carbon|null $finalized_at
 * @property string|null $registration_ip
 * @property string|null $registration_user_agent
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $referrer
 * @property-read \App\Models\User|null $referredUser
 * @property-read \App\Models\ReferralCredit|null $credit
 */
class Referral extends Model
{
    const STATUS_PENDING_VERIFICATION = 'pending_verification';
    const STATUS_REWARDED_PENDING_HOLD = 'rewarded_pending_hold';
    const STATUS_REWARDED = 'rewarded';
    const STATUS_EXPIRED = 'expired';
    const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'referrer_user_id',
        'referred_user_id',
        'referral_code',
        'status',
        'reward_amount',
        'hold_until',
        'finalized_at',
        'registration_ip',
        'registration_user_agent',
    ];

    protected function casts(): array
    {
        return [
            'reward_amount' => 'integer',
            'hold_until' => 'datetime',
            'finalized_at' => 'datetime',
        ];
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_user_id');
    }

    public function referredUser()
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }

    public function credit()
    {
        return $this->hasOne(ReferralCredit::class);
    }
}

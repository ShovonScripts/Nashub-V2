<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $referral_id
 * @property int $amount
 * @property int $remaining
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Referral $referral
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ReferralCreditUsage[] $usages
 */
class ReferralCredit extends Model
{
    const STATUS_AVAILABLE = 'available';
    const STATUS_CONSUMED = 'consumed';
    const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'user_id',
        'referral_id',
        'amount',
        'remaining',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'remaining' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function referral()
    {
        return $this->belongsTo(Referral::class);
    }

    public function usages()
    {
        return $this->hasMany(ReferralCreditUsage::class, 'credit_id');
    }
}

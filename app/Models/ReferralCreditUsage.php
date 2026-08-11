<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $credit_id
 * @property int|null $payment_id
 * @property int $amount
 * @property string|null $type
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ReferralCredit $credit
 * @property-read \App\Models\Payment|null $payment
 */
class ReferralCreditUsage extends Model
{
    const STATUS_PENDING = 'pending';
    const STATUS_USED = 'used';
    const STATUS_RELEASED = 'released';

    const TYPE_CHECKOUT = 'checkout';
    const TYPE_INVOICE = 'invoice';

    protected $fillable = [
        'credit_id',
        'payment_id',
        'amount',
        'type',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }

    public function credit()
    {
        return $this->belongsTo(ReferralCredit::class, 'credit_id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}

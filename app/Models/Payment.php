<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $update_request_id
 * @property string|null $stripe_payment_intent_id
 * @property string|null $invoice_number
 * @property int $amount
 * @property string $type
 * @property string|null $plan_type
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $paid_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\UpdateRequest|null $updateRequest
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\AddonUser[] $addonPurchases
 */
class Payment extends Model
{
    use SoftDeletes;

    const TYPE_SETUP_FEE = 'setup_fee';
    const TYPE_MAINTENANCE = 'maintenance';
    const TYPE_ADDITIONAL_UPDATE = 'additional_update';
    const TYPE_ADDON_PURCHASE = 'addon_purchase';

    const STATUS_COMPLETED = 'completed';
    const STATUS_PENDING = 'pending';
    const STATUS_FAILED = 'failed';

    public static array $types = [
        self::TYPE_SETUP_FEE,
        self::TYPE_MAINTENANCE,
        self::TYPE_ADDITIONAL_UPDATE,
        self::TYPE_ADDON_PURCHASE,
    ];

    public static array $statuses = [
        self::STATUS_COMPLETED,
        self::STATUS_PENDING,
        self::STATUS_FAILED,
    ];

    protected $fillable = [
        'user_id',
        'update_request_id',
        'stripe_payment_intent_id',
        'invoice_number',
        'amount',
        'type',
        'plan_type',
        'status',
        'paid_at',
        'coupon_id',
        'original_amount',
        'discount_amount',
        'final_amount',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'amount' => 'integer',
        'original_amount' => 'integer',
        'discount_amount' => 'integer',
        'final_amount' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function updateRequest()
    {
        return $this->belongsTo(UpdateRequest::class);
    }

    public function addonPurchases()
    {
        return $this->hasMany(\App\Models\AddonUser::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function getFormattedAmount()
    {
        return '£' . number_format($this->amount / 100, 2);
    }

    public static function generateInvoiceNumber(): string
    {
        $lock = Cache::lock('invoice-number', 30);

        try {
            return $lock->get(function () {
                $prefix = Setting::get('invoice_prefix', 'INV-');
                $lastNumber = (int) Setting::get('last_invoice_number', 0);
                $nextNumber = $lastNumber + 1;

                Setting::set('last_invoice_number', $nextNumber);

                $padded = str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
                return $prefix . $padded;
            });
        } catch (\Exception $e) {
            Log::error('Invoice lock failed: ' . $e->getMessage());
            return 'INV-' . now()->format('Ymd-His') . '-' . substr(uniqid(), -4);
        }
    }

    public function getFormattedInvoiceNumber(): ?string
    {
        return $this->invoice_number;
    }
}

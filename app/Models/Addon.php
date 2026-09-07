<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $key
 * @property string $name
 * @property string|null $description
 * @property int $price
 * @property int|null $offer_price
 * @property \Illuminate\Support\Carbon|null $offer_starts_at
 * @property \Illuminate\Support\Carbon|null $offer_ends_at
 * @property bool $is_active
 * @property bool $show_on_checkout
 * @property string|null $stripe_price_id
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\User[] $users
 */
class Addon extends Model
{
    protected static function booted(): void
    {
        // Auto-delete the image file whenever an add-on is removed.
        static::deleting(function (Addon $addon) {
            if ($addon->image && Storage::disk('public')->exists($addon->image)) {
                Storage::disk('public')->delete($addon->image);
            }
        });
    }

    protected $fillable = [
        'key',
        'name',
        'description',
        'image',
        'price',
        'offer_price',
        'offer_starts_at',
        'offer_ends_at',
        'is_active',
        'show_on_checkout',
        'stripe_price_id',
        'sort_order',
    ];

    protected $appends = [
        'effective_price',
        'is_free',
        'has_active_offer',
        'formatted_price',
        'formatted_effective_price',
        'formatted_offer_price',
        'image_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_on_checkout' => 'boolean',
        'offer_starts_at' => 'datetime',
        'offer_ends_at' => 'datetime',
        'price' => 'integer',
        'offer_price' => 'integer',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'addon_user')
            ->using(AddonUser::class)
            ->withPivot('price_paid', 'payment_id', 'purchased_at')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVisibleOnCheckout($query)
    {
        return $query->where('show_on_checkout', true);
    }

    public function scopeSortable($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getEffectivePriceAttribute(): int
    {
        if ($this->offer_price !== null && $this->offer_starts_at && $this->offer_ends_at) {
            $now = now();
            if ($now >= $this->offer_starts_at && $now <= $this->offer_ends_at) {
                return $this->offer_price;
            }
        }
        return $this->price;
    }

    public function getIsFreeAttribute(): bool
    {
        return $this->effective_price === 0;
    }

    public function getHasActiveOfferAttribute(): bool
    {
        if ($this->offer_price !== null && $this->offer_starts_at && $this->offer_ends_at) {
            $now = now();
            return $now >= $this->offer_starts_at && $now <= $this->offer_ends_at;
        }
        return false;
    }

    public function getFormattedPriceAttribute(): string
    {
        return '£' . number_format($this->price / 100, 2);
    }

    public function getFormattedEffectivePriceAttribute(): string
    {
        return '£' . number_format($this->effective_price / 100, 2);
    }

    public function getFormattedOfferPriceAttribute(): ?string
    {
        return $this->offer_price !== null ? '£' . number_format($this->offer_price / 100, 2) : null;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::url($this->image) : null;
    }
}
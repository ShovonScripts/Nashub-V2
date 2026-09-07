<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $whatsapp
 * @property string|null $telegram
 * @property string $website_type
 * @property string $description
 * @property string $status
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $read_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class WebsiteRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'whatsapp',
        'telegram',
        'website_type',
        'description',
        'status',
        'notes',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function scopeNew($query)
    {
        return $query->whereNull('read_at');
    }

    public function markAsRead(): void
    {
        if (!$this->read_at) {
            $this->update(['read_at' => now()]);
        }
    }

    public function getFormattedWebsiteTypeAttribute(): string
    {
        return match ($this->website_type) {
            'business' => 'Business Website',
            'ecommerce' => 'E-Commerce',
            'portfolio' => 'Portfolio',
            'blog' => 'Blog',
            'landing_page' => 'Landing Page',
            'other' => 'Other',
            default => ucfirst($this->website_type),
        };
    }
}

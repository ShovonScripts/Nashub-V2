<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSetting extends Model
{
    protected static function booted(): void
    {
        // Auto-delete the background image whenever a hero setting row is removed.
        static::deleting(function (HeroSetting $setting) {
            if ($setting->background_image && Storage::disk('public')->exists($setting->background_image)) {
                Storage::disk('public')->delete($setting->background_image);
            }
        });
    }

    protected $fillable = [
        'page',
        'title',
        'subtitle',
        'background_image',
    ];

    public function scopeForPage($query, string $page)
    {
        return $query->where('page', $page);
    }
}

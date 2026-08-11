<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property string $section
 * @property string $key
 * @property string $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Content extends Model
{
    protected $fillable = [
        'section',
        'key',
        'value',
    ];

    public static function get($section, $key, $default = null)
    {
        $sectionData = static::getSection($section);
        return $sectionData[$key] ?? $default;
    }

    public static function set($section, $key, $value)
    {
        if (is_string($value) && !str_starts_with($value, '[') && !str_starts_with($value, '{')) {
            $value = \Stevebauman\Purify\Facades\Purify::clean($value);
        }
        $result = static::updateOrCreate(
            ['section' => $section, 'key' => $key],
            ['value' => $value]
        );
        Cache::forget('content_section_' . $section);
        Cache::forget('content_all');
        return $result;
    }

    public static function getSection($section)
    {
        return Cache::rememberForever('content_section_' . $section, function () use ($section) {
            return static::where('section', $section)->pluck('value', 'key')->toArray();
        });
    }

    protected static function booted()
    {
        static::saved(fn () => Cache::forget('content_all'));
        static::deleted(fn () => Cache::forget('content_all'));
    }
}

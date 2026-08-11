<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

/**
 * @property int $id
 * @property string $key
 * @property string|null $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Setting extends Model
{
    const CACHE_KEY_ALL = 'settings_all';
    protected $fillable = [
        'key',
        'value',
    ];

    protected static array $encryptedKeys = [
        'stripe_webhook_secret',
        'paypal_secret',
    ];

    protected static function cacheKey($key): string
    {
        return 'setting_' . $key;
    }

    protected static function isEncrypted(string $key): bool
    {
        return in_array($key, static::$encryptedKeys, true);
    }

    public static function get($key, $default = null)
    {
        return Cache::remember(static::cacheKey($key), 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            if (!$setting) {
                return $default;
            }
            $value = $setting->value;
            if (static::isEncrypted($key) && $value) {
                try {
                    return Crypt::decryptString($value);
                } catch (\Exception $e) {
                    Log::error('Failed to decrypt setting: ' . $key, [
                        'exception' => $e->getMessage(),
                    ]);
                    throw new \RuntimeException('Could not decrypt secure setting: ' . $key);
                }
            }
            return $value;
        });
    }

    public static function set($key, $value)
    {
        if (static::isEncrypted($key) && $value) {
            $value = Crypt::encryptString($value);
        }
        $result = static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
        Cache::forget(static::cacheKey($key));
        Cache::forget(self::CACHE_KEY_ALL);
        return $result;
    }

    protected static function booted()
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY_ALL));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY_ALL));
    }

    public static function getLogo()
    {
        return static::get('site_logo');
    }

    public static function getFavicon()
    {
        return static::get('site_favicon');
    }

    public static function getSiteName()
    {
        return static::get('site_name', config('app.name'));
    }

    public static function getSiteTitle()
    {
        return static::get('site_title', config('app.name'));
    }

    public static function getSiteDescription()
    {
        return static::get('site_description', 'Professional Portfolio Websites Made Simple');
    }

    public static function getSiteEmail()
    {
        return static::get('site_email', config('mail.from.address'));
    }

    public static function getSocialLinks()
    {
        $platforms = ['facebook', 'instagram', 'linkedin', 'youtube', 'tiktok', 'github', 'twitter'];
        $links = [];
        foreach ($platforms as $platform) {
            $url = static::get('social_' . $platform);
            if ($url) {
                $links[$platform] = $url;
            }
        }
        return $links;
    }

    public static function getSupportTelegram()
    {
        return static::get('support_telegram', '');
    }

    public static function getSupportWhatsapp()
    {
        return static::get('support_whatsapp', '');
    }

    public static function getSupportPlatform()
    {
        return static::get('support_platform', 'telegram');
    }

    public static function getSupportContact()
    {
        $platform = static::getSupportPlatform();
        if ($platform === 'whatsapp') {
            return static::getSupportWhatsapp();
        }
        return static::getSupportTelegram();
    }
}

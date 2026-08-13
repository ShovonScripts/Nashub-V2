<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        try {
            if (Schema::hasTable('settings')) {
                $settings = Cache::rememberForever(Setting::CACHE_KEY_ALL, function () {
                    return Setting::all()->pluck('value', 'key')->toArray();
                });

                // Site identity
                if (isset($settings['site_name'])) {
                    Config::set('app.name', $settings['site_name']);
                }
                if (isset($settings['timezone'])) {
                    Config::set('app.timezone', $settings['timezone']);
                    date_default_timezone_set($settings['timezone']);
                }

                // Mail settings
                $mailMappings = [
                    'mail_driver' => 'mail.default',
                    'mail_host' => 'mail.mailers.smtp.host',
                    'mail_port' => 'mail.mailers.smtp.port',
                    'mail_username' => 'mail.mailers.smtp.username',
                    'mail_password' => 'mail.mailers.smtp.password',
                    'mail_encryption' => 'mail.mailers.smtp.encryption',
                    'mail_from_address' => 'mail.from.address',
                    'mail_from_name' => 'mail.from.name',
                ];
                foreach ($mailMappings as $dbKey => $configKey) {
                    if (isset($settings[$dbKey]) && $settings[$dbKey] !== '') {
                        Config::set($configKey, $settings[$dbKey]);
                    }
                }

                // Stripe settings — intentionally NOT overridden from DB.
                // Stripe keys MUST come from .env for security.
                // See config/cashier.php for env mappings.
            }
        } catch (\Exception $e) {
            Log::warning('Could not load settings from database: ' . $e->getMessage());
        }

        // Validate critical Stripe configuration
        $webhookSecret = config('cashier.webhook.secret');
        if (!$webhookSecret || str_starts_with((string) $webhookSecret, 'whsec_YOUR_')) {
            Log::critical('STRIPE WEBHOOK SECRET IS NOT CONFIGURED. Go to https://dashboard.stripe.com/webhooks, get your signing secret, and run: php artisan nashub:set-webhook-secret whsec_...');
        }

        // Password complexity rules
        Password::defaults(function () {
            return Password::min(8);
        });

        // Enforce secure session cookies in production
        if (app()->environment('production')) {
            Config::set('session.secure', true);
        }

        // Rate limiters
        RateLimiter::for('contact', function (\Illuminate\Http\Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('blog', function (\Illuminate\Http\Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('admin', function (\Illuminate\Http\Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('subdomain', function (\Illuminate\Http\Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        RateLimiter::for('media', function (\Illuminate\Http\Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });
    }
}

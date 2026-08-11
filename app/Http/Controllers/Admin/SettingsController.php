<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        $hiddenKeys = [];
        foreach ($hiddenKeys as $key) {
            unset($settings[$key]);
        }
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            // General
            'site_name' => 'nullable|string|max:255',
            'site_title' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:500',
            'site_description' => 'nullable|string|max:500',
            'admin_email' => 'nullable|email|max:255',
            'support_email' => 'nullable|email|max:255',
            'site_email' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'support_telegram' => 'nullable|string|max:50',
            'support_whatsapp' => 'nullable|string|max:50',
            'support_platform' => 'nullable|string|in:telegram,whatsapp',
            'timezone' => 'nullable|string|max:50',
            'language' => 'nullable|string|max:10',
            'company_name' => 'nullable|string|max:255',
            'company_legal' => 'nullable|string|max:500',
            'maintenance_mode' => 'nullable|boolean',
            'site_logo' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'site_favicon' => 'nullable|image|mimes:png,jpg,jpeg,ico,svg|max:512',

            // SEO Global
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:500',
            'og_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'ga_id' => 'nullable|string|max:50',
            'fb_pixel_id' => 'nullable|string|max:50',
            'schema_markup' => 'nullable|string',
            'robots_txt' => 'nullable|string',
            'sitemap_enabled' => 'nullable|boolean',

            // Email
            'mail_driver' => 'nullable|string|max:50',
            'mail_host' => 'nullable|string|max:255',
            'mail_port' => 'nullable|string|max:10',
            'mail_username' => 'nullable|string|max:255',
            // mail_password — must come from .env only
            'mail_encryption' => 'nullable|string|max:10',
            'mail_from_address' => 'nullable|email|max:255',
            'mail_from_name' => 'nullable|string|max:255',

            // Social
            'social_facebook' => 'nullable|string|max:255',
            'social_instagram' => 'nullable|string|max:255',
            'social_linkedin' => 'nullable|string|max:255',
            'social_youtube' => 'nullable|string|max:255',
            'social_tiktok' => 'nullable|string|max:255',
            'social_github' => 'nullable|string|max:255',
            'social_twitter' => 'nullable|string|max:255',

            // Payment - Stripe
            'stripe_price_id_monthly' => 'nullable|string|max:255',
            'stripe_price_id_yearly' => 'nullable|string|max:255',
            'stripe_webhook_secret' => 'nullable|string|max:255',

            // Payment - PayPal
            'paypal_client_id' => 'nullable|string|max:255',
            'paypal_secret' => 'nullable|string|max:500',
            'paypal_mode' => 'nullable|string|in:sandbox,live',

            'currency' => 'nullable|string|max:10',
            'invoice_prefix' => 'nullable|string|max:50',
            'last_invoice_number' => 'nullable|integer|min:0',
            'invoice_footer' => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('site_logo')) {
            $this->deleteOldFile(Setting::get('site_logo'));
            $logo = $request->file('site_logo');
            $logoName = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads'), $logoName);
            Setting::set('site_logo', '/uploads/' . $logoName);
            unset($validated['site_logo']);
        }

        if ($request->hasFile('site_favicon')) {
            $this->deleteOldFile(Setting::get('site_favicon'));
            $favicon = $request->file('site_favicon');
            $faviconName = 'favicon_' . time() . '.' . $favicon->getClientOriginalExtension();
            $favicon->move(public_path('uploads'), $faviconName);
            Setting::set('site_favicon', '/uploads/' . $faviconName);
        }

        if ($request->hasFile('og_image')) {
            $this->deleteOldFile(Setting::get('og_image'));
            $og = $request->file('og_image');
            $ogName = 'og_' . time() . '.' . $og->getClientOriginalExtension();
            $og->move(public_path('uploads'), $ogName);
            Setting::set('og_image', '/uploads/' . $ogName);
        }

        // Preserve secrets when password fields are left empty
        $secretKeys = ['mail_password', 'stripe_webhook_secret', 'paypal_secret'];
        foreach ($secretKeys as $secretKey) {
            if (isset($validated[$secretKey]) && $validated[$secretKey] === '') {
                unset($validated[$secretKey]);
            }
        }

        // Pricing now managed via dedicated admin/pricing page
        foreach (['setup_fee', 'monthly_hosting', 'major_update'] as $oldPricingKey) {
            unset($validated[$oldPricingKey]);
        }

        foreach ($validated as $key => $value) {
            if (in_array($key, ['site_logo', 'site_favicon', 'og_image'])) {
                continue;
            }
            Setting::set($key, $value);
        }

        // Apply settings to runtime config immediately
        $this->applyRuntimeConfig($validated);

        $tab = $request->input('_tab', 'general');
        return redirect()->route('admin.settings.index', ['tab' => $tab])->with('success', 'Settings updated successfully.');
    }

    protected function deleteOldFile($filePath)
    {
        if ($filePath) {
            $fullPath = public_path(ltrim($filePath, '/'));
            if (file_exists($fullPath) && is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    protected function applyRuntimeConfig(array $validated)
    {
        if (isset($validated['site_name'])) {
            Config::set('app.name', $validated['site_name']);
        }
        if (isset($validated['timezone'])) {
            Config::set('app.timezone', $validated['timezone']);
            date_default_timezone_set($validated['timezone']);
        }

        // Apply mail config
        $mailConfig = [];
        if (isset($validated['mail_driver'])) $mailConfig['driver'] = $validated['mail_driver'];
        if (isset($validated['mail_host'])) $mailConfig['host'] = $validated['mail_host'];
        if (isset($validated['mail_port'])) $mailConfig['port'] = $validated['mail_port'];
        if (isset($validated['mail_username'])) $mailConfig['username'] = $validated['mail_username'];
        // mail_password intentionally not applied from DB — must come from .env
        if (isset($validated['mail_encryption'])) $mailConfig['encryption'] = $validated['mail_encryption'];
        if (isset($validated['mail_from_address'])) $mailConfig['from']['address'] = $validated['mail_from_address'];
        if (isset($validated['mail_from_name'])) $mailConfig['from']['name'] = $validated['mail_from_name'];

        foreach ($mailConfig as $key => $value) {
            Config::set("mail.$key", $value);
        }

        // Apply maintenance mode
        if (isset($validated['maintenance_mode'])) {
            $isDown = app()->isDownForMaintenance();
            if ($validated['maintenance_mode'] == '1' && !$isDown) {
                try {
                                        $secret = Setting::get('maintenance_secret');
                    if (!$secret) {
                        $secret = bin2hex(random_bytes(16));
                        Setting::set('maintenance_secret', $secret);
                    }
                    Artisan::call('down', ['--secret' => $secret]);
                } catch (\Exception $e) {
                    Log::warning('Could not enable maintenance mode: ' . $e->getMessage());
                }
            } elseif ($validated['maintenance_mode'] == '0' && $isDown) {
                try {
                    Artisan::call('up');
                } catch (\Exception $e) {
                    Log::warning('Could not disable maintenance mode: ' . $e->getMessage());
                }
            }
        }

        // Stripe config intentionally NOT applied from DB — must come from .env
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        // Load saved mail settings before sending
        $this->loadMailConfigFromDb();

        try {
            $fromName = Setting::get('mail_from_name', config('app.name'));
            $fromAddress = Setting::get('mail_from_address', 'hello@nashub.uk');

            Mail::raw('This is a test email from your NasHub settings. If you receive this, your email configuration is working correctly.', function ($message) use ($request, $fromName, $fromAddress) {
                $message->to($request->test_email)
                    ->subject('Test Email from NasHub')
                    ->from($fromAddress, $fromName);
            });

            return back()->with('success', 'Test email sent successfully to ' . $request->test_email);
        } catch (\Exception $e) {
            Log::error('Test email failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }

    protected function loadMailConfigFromDb()
    {
        $keys = [
            'mail_driver' => 'mail.driver',
            'mail_host' => 'mail.host',
            'mail_port' => 'mail.port',
            'mail_username' => 'mail.username',
            // mail_password intentionally excluded — must come from .env only
            'mail_encryption' => 'mail.encryption',
            'mail_from_address' => 'mail.from.address',
            'mail_from_name' => 'mail.from.name',
        ];

        foreach ($keys as $dbKey => $configKey) {
            $value = Setting::get($dbKey);
            if ($value !== null && $value !== '') {
                Config::set($configKey, $value);
            }
        }
    }

    public function branding()
    {
        return view('admin.branding.index');
    }

    public function uploadBranding(Request $request)
    {
        $request->validate([
            'branding_images' => 'required|array',
            'branding_images.*' => 'image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        $existing = json_decode(Content::get('home', 'branding_images', '[]'), true);
        $uploadDir = public_path('uploads/branding');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($request->file('branding_images') as $file) {
            $filename = 'branding_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $existing[] = [
                'path' => '/uploads/branding/' . $filename,
                'alt' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            ];
        }

        Content::set('home', 'branding_images', json_encode($existing));

        return redirect()->route('admin.settings.branding')
            ->with('success', 'Branding images uploaded successfully.');
    }

    public function deleteBranding(Request $request)
    {
        $request->validate(['index' => 'required|integer']);

        $existing = json_decode(Content::get('home', 'branding_images', '[]'), true);
        $index = $request->integer('index');

        if (isset($existing[$index])) {
            $filePath = public_path(ltrim($existing[$index]['path'], '/'));
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
            array_splice($existing, $index, 1);
            Content::set('home', 'branding_images', json_encode($existing));
        }

        return redirect()->route('admin.settings.branding')
            ->with('success', 'Branding image deleted.');
    }

    public function pricingBanners()
    {
        return view('admin.branding.pricing-banners');
    }

    public function uploadPricingBanner(Request $request)
    {
        $request->validate([
            'pricing_banners' => 'required|array',
            'pricing_banners.*' => 'image|mimes:png,jpg,jpeg,webp|max:5120',
        ]);

        $existing = json_decode(Content::get('home', 'pricing_banners', '[]'), true);
        $uploadDir = public_path('uploads/pricing-banners');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($request->file('pricing_banners') as $file) {
            $filename = 'pricing_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $existing[] = [
                'path' => '/uploads/pricing-banners/' . $filename,
                'alt' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            ];
        }

        Content::set('home', 'pricing_banners', json_encode($existing));

        return redirect()->route('admin.settings.pricing-banners')
            ->with('success', 'Pricing banners uploaded successfully.');
    }

    public function deletePricingBanner(Request $request)
    {
        $request->validate(['index' => 'required|integer']);

        $existing = json_decode(Content::get('home', 'pricing_banners', '[]'), true);
        $index = $request->integer('index');

        if (isset($existing[$index])) {
            $filePath = public_path(ltrim($existing[$index]['path'], '/'));
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
            array_splice($existing, $index, 1);
            Content::set('home', 'pricing_banners', json_encode($existing));
        }

        return redirect()->route('admin.settings.pricing-banners')
            ->with('success', 'Pricing banner deleted.');
    }

    public function clearCache(Request $request, $type = null)
    {
        $commands = $type ? [$type => match($type) {
            'view' => 'view:clear',
            'config' => 'config:clear',
            'route' => 'route:clear',
            'cache' => 'cache:clear',
            'optimize' => 'optimize:clear',
            default => null,
        }] : [
            'View' => 'view:clear',
            'Config' => 'config:clear',
            'Route' => 'route:clear',
            'Application Cache' => 'cache:clear',
            'Optimized' => 'optimize:clear',
        ];

        $results = [];
        foreach ($commands as $label => $command) {
            if (!$command) {
                $results[$type] = 'Unknown type';
                continue;
            }
            try {
                Artisan::call($command);
                $results[$label] = 'Cleared';
            } catch (\Exception $e) {
                $results[$label] = 'Failed';
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'results' => $results]);
        }

        $parts = array_map(fn($k, $v) => "$k → $v", array_keys($results), array_values($results));
        return back()->with('success', 'Cache cleared: ' . implode(', ', $parts));
    }
}

<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\ContactSubmission;
use App\Models\Content;
use App\Models\HeroSetting;
use App\Models\SupportToken;
use App\Models\UpdateRequest;
use App\Models\WebsiteRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer(['frontend.*', 'layouts.frontend', 'layouts.guest'], function ($view) {
            $settings = Cache::rememberForever(\App\Models\Setting::CACHE_KEY_ALL, function () {
                return \App\Models\Setting::all()->pluck('value', 'key')->toArray();
            });

            $socialPlatforms = ['facebook', 'instagram', 'linkedin', 'youtube', 'tiktok', 'github', 'twitter'];
            $social = [];
            foreach ($socialPlatforms as $platform) {
                if (!empty($settings['social_' . $platform])) {
                    $social[$platform] = $settings['social_' . $platform];
                }
            }

            $supportPlatform = $settings['support_platform'] ?? 'telegram';
            $view->with('siteSettings', [
                'name' => $settings['site_name'] ?? config('app.name'),
                'title' => $settings['site_title'] ?? config('app.name'),
                'description' => $settings['site_description'] ?? 'Professional Portfolio Websites Made Simple',
                'email' => $settings['site_email'] ?? config('mail.from.address'),
                'logo' => $settings['site_logo'] ?? null,
                'favicon' => $settings['site_favicon'] ?? null,
                'company_name' => $settings['company_name'] ?? config('nashub.company.name'),
                'company_legal' => $settings['company_legal'] ?? config('nashub.company.legal'),
                'social' => $social,
                'support_telegram' => $settings['support_telegram'] ?? '',
                'support_whatsapp' => $settings['support_whatsapp'] ?? '',
                'support_platform' => $supportPlatform,
                'support_contact' => $settings['support_' . $supportPlatform] ?? '',
                'announcement_text' => $settings['announcement_text'] ?? '',
                'announcement_enabled' => $settings['announcement_enabled'] ?? false,
                'overview_video_enabled' => $settings['overview_video_enabled'] ?? false,
                'overview_video_url' => $settings['overview_video_url'] ?? '',
                'overview_video_eyebrow' => $settings['overview_video_eyebrow'] ?? 'See It In Action',
                'overview_video_heading_part1' => $settings['overview_video_heading_part1'] ?? 'How NasHub',
                'overview_video_heading_part2' => $settings['overview_video_heading_part2'] ?? 'Works For You',
                'overview_video_description' => $settings['overview_video_description'] ?? 'Watch how easy it is to get your own professional portfolio website — no coding required',
            ]);

            $view->with('globalSeo', function ($page) {
                return \App\Models\SeoSetting::forPage($page);
            });

            $sections = ['home', 'pricing', 'how-it-works', 'contact', 'footer'];
            $contentData = [];
            foreach ($sections as $section) {
                $contentData[$section] = Content::getSection($section);
            }
            $view->with('siteContent', $contentData);

            $heroSettings = Cache::remember('hero_settings', 3600, function () {
                return HeroSetting::all()->keyBy('page');
            });
            $view->with('heroSettings', $heroSettings);

            $heroMap = [
                'showcase' => 'showcase',
                'pricing' => 'pricing',
                'how-it-works' => 'how-it-works',
                'blog.*' => 'blog',
                'contact' => 'contact',
            ];
            $currentRoute = request()->route()?->getName();
            $heroPage = null;
            foreach ($heroMap as $pattern => $page) {
                if (str_contains($pattern, '*')) {
                    $prefix = str_replace('*', '', $pattern);
                    if ($currentRoute && str_starts_with($currentRoute, $prefix)) {
                        $heroPage = $page;
                        break;
                    }
                } elseif ($currentRoute === $pattern) {
                    $heroPage = $page;
                    break;
                }
            }
            $view->with('hero', $heroPage && isset($heroSettings[$heroPage]) ? $heroSettings[$heroPage] : null);
        });

        View::composer(['user.*', 'layouts.user'], function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                if (!$view->offsetExists('profile')) {
                    $view->with('profile', $user->profile);
                }
                $pendingUpdateCount = 0;
                if ($user instanceof \Illuminate\Database\Eloquent\Model && method_exists($user, 'updateRequests')) {
                    $pendingUpdateCount = $user->updateRequests()
                        ->whereIn('status', ['pending', 'in_progress'])
                        ->count();
                }
                $view->with('pendingUpdateCount', $pendingUpdateCount);

                $userOpenTicketCount = $user->supportTokens()
                    ->whereIn('status', ['open', 'in_progress'])
                    ->count();
                $view->with('userOpenTicketCount', $userOpenTicketCount);

                $userPendingApplicationCount = $user->applications()
                    ->whereIn('status', ['submitted', 'revision_requested'])
                    ->count();
                $view->with('userPendingApplicationCount', $userPendingApplicationCount);

                $settings = Cache::rememberForever(\App\Models\Setting::CACHE_KEY_ALL, function () {
                    return \App\Models\Setting::all()->pluck('value', 'key')->toArray();
                });

                $view->with('announcement_text', $settings['announcement_text'] ?? '');
                $view->with('announcement_enabled', $settings['announcement_enabled'] ?? false);
            }
        });

        View::composer(['admin.*', 'layouts.admin'], function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                if (!$view->offsetExists('profile')) {
                    $view->with('profile', $user->profile);
                }

                $adminPendingApplicationCount = Application::where('status', 'submitted')->count();
                $view->with('adminPendingApplicationCount', $adminPendingApplicationCount);

                $adminPendingUpdateRequestCount = UpdateRequest::where('status', 'pending')->count();
                $view->with('adminPendingUpdateRequestCount', $adminPendingUpdateRequestCount);

                $adminOpenTicketCount = SupportToken::whereNotIn('status', [SupportToken::STATUS_RESOLVED, SupportToken::STATUS_CLOSED])
                    ->where(function ($q) {
                        $q->where('status', SupportToken::STATUS_OPEN)
                            ->orWhere('last_reply_by', SupportToken::SENDER_USER);
                    })
                    ->count();
                $view->with('adminOpenTicketCount', $adminOpenTicketCount);

                $adminUnreadMessageCount = ContactSubmission::whereNull('read_at')->count();
                $view->with('adminUnreadMessageCount', $adminUnreadMessageCount);

                $adminPendingWebsiteRequestCount = WebsiteRequest::where('status', 'new')->count();
                $view->with('adminPendingWebsiteRequestCount', $adminPendingWebsiteRequestCount);

                $adminUnreadNotificationCount = $user->unreadNotifications()->count();
                $view->with('adminUnreadNotificationCount', $adminUnreadNotificationCount);
            }
        });
    }
}

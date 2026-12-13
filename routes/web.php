<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PricingController;
use App\Http\Controllers\Frontend\ShowcaseController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\PortfolioController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\LikeController;
use App\Http\Controllers\Frontend\CommentController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\ApplicationController as UserApplicationController;
use App\Http\Controllers\User\MediaController as UserMediaController;
use App\Http\Controllers\User\UpdateRequestController as UserUpdateRequestController;
use App\Http\Controllers\User\PaymentController as UserPaymentController;
use App\Http\Controllers\User\PackageController as UserPackageController;
use App\Http\Controllers\User\CouponController as UserCouponController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\AdminController as AdminAdminController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\UpdateRequestController as AdminUpdateRequestController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\SeoController as AdminSeoController;
use App\Http\Controllers\Admin\AddonController as AdminAddonController;
use App\Http\Controllers\Admin\ContactSubmissionController as AdminContactSubmissionController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\ReferralController as AdminReferralController;
use App\Http\Controllers\Admin\AuditController as AdminAuditController;
use App\Http\Controllers\Admin\AdminNoteController as AdminAdminNoteController;
use App\Http\Controllers\Admin\PricingController as AdminPricingController;
use App\Http\Controllers\Admin\NotificationPreferenceController as AdminNotificationPreferenceController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\User\AddonController as UserAddonController;
use App\Http\Controllers\User\BusinessCardController as UserBusinessCardController;
use App\Http\Controllers\User\SupportTokenController;
use App\Http\Controllers\Frontend\WebsiteRequestController;
use App\Http\Controllers\Admin\WebsiteRequestController as AdminWebsiteRequestController;

// ─────────────────────────────
// SUPPORT TICKETS (User)
// ─────────────────────────────

// Subdomain portfolio routes (moved from global web middleware — only runs on *.nashub.uk)
Route::domain('{subdomain}.' . config('nashub.portfolio_base_domain', 'nashub.uk'))
    ->middleware(['subdomain', 'throttle:subdomain'])
    ->group(function () {
        Route::any('/{path?}', function () {
            abort(404);
        })->where('path', '.*');
    });

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
Route::get('/showcase', [ShowcaseController::class, 'index'])->name('showcase');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::middleware('throttle:contact')->post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::middleware('throttle:contact')->post('/website-request', [WebsiteRequestController::class, 'store'])->name('website-request.store');
Route::get('/how-it-works', [HomeController::class, 'howItWorks'])->name('how-it-works');
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/feed.xml', [BlogController::class, 'feed'])->name('blog.feed');
Route::get('/search', SearchController::class)->name('search');

Route::get('/robots.txt', function () {
    $robots = \App\Models\Setting::get('robots_txt');
    if (!$robots) {
        $robots = "User-agent: *\nAllow: /\nDisallow: /user/\nDisallow: /admin/\nDisallow: /storage/\nDisallow: /login\nDisallow: /register\nDisallow: /password/*\nDisallow: /search\n\nSitemap: " . url('/sitemap.xml');
    }
    return response($robots, 200)->header('Content-Type', 'text/plain');
});

Route::get('/sitemap.xml', function () {
    if (!\App\Models\Setting::get('sitemap_enabled', true)) {
        abort(404);
    }
    $posts = \App\Models\BlogPost::published()->latest('published_at')->get();
    $profiles = \App\Models\Profile::where('status', 'live')->get();
    return response()->view('sitemap', compact('posts', 'profiles'))->header('Content-Type', 'application/xml');
});

Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');

// ─────────────────────────────
// BLOG INTERACTIONS (Auth required)
// ─────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::middleware('throttle:blog')->group(function () {
        Route::post('/blog/{post}/like', [LikeController::class, 'toggle'])->name('blog.like');
        Route::post('/blog/{post}/comments', [CommentController::class, 'store'])->name('blog.comments.store');
        Route::delete('/blog/{post}/comments/{comment}', [CommentController::class, 'destroy'])->name('blog.comments.destroy');
    });
});

// ─────────────────────────────
// USER DASHBOARD & PROFILE
// ─────────────────────────────
Route::middleware(['auth', 'verified'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // ===== Support Tokens =====
    Route::get('/support-tokens', [SupportTokenController::class, 'index'])
        ->name('support-tokens.index');

    Route::get('/support-tokens/create', [SupportTokenController::class, 'create'])
        ->name('support-tokens.create');

    Route::post('/support-tokens', [SupportTokenController::class, 'store'])
    ->name('support-tokens.store');

    Route::get('/support-tokens/{supportToken}', [SupportTokenController::class, 'show'])
    ->name('support-tokens.show');

    Route::post('/support-tokens/{supportToken}/reply', [SupportTokenController::class, 'reply'])
    ->name('support-tokens.reply');

    Route::get('/profile/create', [UserProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile', [UserProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [UserProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/sections', [UserProfileController::class, 'saveSection'])->name('profile.sections.store');
    Route::delete('/profile/sections/{id}', [UserProfileController::class, 'deleteSection'])->name('profile.sections.destroy');
    Route::get('/profile/resume/pdf', [UserProfileController::class, 'downloadResume'])->name('profile.resume.pdf');

    Route::resource('applications', UserApplicationController::class)->except(['edit', 'update']);

    Route::get('/packages/choose', [UserPackageController::class, 'choose'])->name('packages.choose');
    Route::post('/packages', [UserPackageController::class, 'store'])->name('packages.store');
    Route::post('/packages/check-slug', [UserPackageController::class, 'checkSlug'])->name('packages.check-slug');

    Route::resource('media', UserMediaController::class)->except('store');
    Route::post('media', [UserMediaController::class, 'store'])->name('media.store')->middleware('throttle:media');

    Route::resource('update-requests', UserUpdateRequestController::class)->except(['edit', 'update', 'destroy']);

    Route::get('/addons', [UserAddonController::class, 'index'])->name('addons.index');
    Route::get('/business-card', [UserBusinessCardController::class, 'index'])->name('business-card');
    Route::post('/coupons/validate', [UserCouponController::class, 'validate'])->name('coupons.validate')->middleware('throttle:20,1');

    Route::get('/payments', [UserPaymentController::class, 'index'])->name('payments.index');
    Route::match(['get', 'post'], '/payments/checkout', [UserPaymentController::class, 'checkout'])->name('payments.checkout');
    Route::get('/payments/success', [UserPaymentController::class, 'success'])->name('payments.success');
    Route::get('/payments/cancel', [UserPaymentController::class, 'cancel'])->name('payments.cancel');
    Route::post('/payments/subscription', [UserPaymentController::class, 'createSubscription'])->name('payments.subscription');
    Route::post('/payments/subscription/cancel', [UserPaymentController::class, 'cancelSubscription'])->name('payments.subscription.cancel');
    Route::post('/payments/subscription/resume', [UserPaymentController::class, 'resumeSubscription'])->name('payments.subscription.resume');
    Route::get('/payments/invoice/{id}', [UserPaymentController::class, 'downloadInvoice'])->name('payments.invoice');

    // ===== Account Settings =====
    Route::get('/account/change-password', function () {
        return view('user.account.change-password');
    })->name('account.change-password');

    // ===== Help Center =====
    Route::get('/help', [\App\Http\Controllers\User\HelpCenterController::class, 'index'])->name('help');
});

// Impersonation leave route must be accessible while impersonating a non-admin user
Route::middleware(['auth', 'verified'])->get('/admin/impersonate/leave', [AdminUserController::class, 'leaveImpersonation'])->name('admin.users.impersonate.leave');

// ─────────────────────────────
// ADMIN PANEL
// ─────────────────────────────
Route::middleware(['auth', 'verified', 'admin', 'throttle:admin', 'log.admin.audit'])->prefix('admin')->name('admin.')->group(function () {
    // Coupons management
    Route::resource('coupons', AdminCouponController::class)->except(['show']);
    Route::post('/coupons/{id}/toggle-active', [AdminCouponController::class, 'toggleActive'])->name('coupons.toggle-active');

    // Referrals management
    Route::get('/referrals', [AdminReferralController::class, 'index'])->name('referrals.index');
    Route::get('/referrals/{id}', [AdminReferralController::class, 'show'])->name('referrals.show');
    Route::post('/referrals/{id}/void', [AdminReferralController::class, 'void'])->name('referrals.void');
    Route::post('/referrals/{id}/flag-fraud', [AdminReferralController::class, 'flagFraud'])->name('referrals.flag-fraud');
    Route::post('/referrals/{id}/clear-fraud', [AdminReferralController::class, 'clearFraud'])->name('referrals.clear-fraud');
    Route::post('/referrals/adjust-credit', [AdminReferralController::class, 'adjustCredit'])->name('referrals.adjust-credit');

    // Add-ons management
    Route::resource('addons', AdminAddonController::class)->except(['show']);
    Route::post('/addons/{id}/toggle-active', [AdminAddonController::class, 'toggleActive'])->name('addons.toggle-active');
    Route::post('/addons/{id}/toggle-checkout', [AdminAddonController::class, 'toggleCheckout'])->name('addons.toggle-checkout');
    Route::get('/addons/{addon}/purchasers', [AdminAddonController::class, 'purchasers'])->name('addons.purchasers');

    // Testimonials management
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class)->except(['show']);
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', AdminUserController::class);
    Route::post('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('/users/{id}/impersonate', [AdminUserController::class, 'impersonate'])->name('users.impersonate');

    Route::resource('admins', AdminAdminController::class)->except(['show']);
    Route::post('/admins/{id}/toggle-status', [AdminAdminController::class, 'toggleStatus'])->name('admins.toggle-status');

    Route::resource('profiles', AdminProfileController::class)->except(['show']);
    Route::get('/profiles/{slug}', [AdminProfileController::class, 'show'])->name('profiles.show');

    Route::resource('applications', AdminApplicationController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
    Route::post('/applications/{id}/approve', [AdminApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{id}/publish', [AdminApplicationController::class, 'publish'])->name('applications.publish');
    Route::post('/applications/{id}/reject', [AdminApplicationController::class, 'reject'])->name('applications.reject');
    Route::post('/applications/{id}/revision', [AdminApplicationController::class, 'requestRevision'])->name('applications.revision');

    Route::resource('payments', AdminPaymentController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('update-requests', AdminUpdateRequestController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
    Route::post('/update-requests/{id}/in-progress', [AdminUpdateRequestController::class, 'markInProgress'])->name('update-requests.in-progress');
    Route::post('/update-requests/{id}/completed', [AdminUpdateRequestController::class, 'markCompleted'])->name('update-requests.completed');
    Route::post('/update-requests/{id}/rejected', [AdminUpdateRequestController::class, 'markRejected'])->name('update-requests.rejected');

    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [AdminNotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-email', [AdminSettingsController::class, 'testEmail'])->name('settings.test-email');
    Route::post('/settings/clear-cache/{type?}', [AdminSettingsController::class, 'clearCache'])->name('settings.clear-cache');
    Route::get('/branding', [AdminSettingsController::class, 'branding'])->name('settings.branding');
    Route::post('/branding/upload', [AdminSettingsController::class, 'uploadBranding'])->name('settings.branding.upload');
    Route::post('/branding/delete', [AdminSettingsController::class, 'deleteBranding'])->name('settings.branding.delete');

    Route::get('/pricing-banners', [AdminSettingsController::class, 'pricingBanners'])->name('settings.pricing-banners');
    Route::post('/pricing-banners/upload', [AdminSettingsController::class, 'uploadPricingBanner'])->name('settings.pricing-banners.upload');
    Route::post('/pricing-banners/delete', [AdminSettingsController::class, 'deletePricingBanner'])->name('settings.pricing-banners.delete');

    Route::get('/audits', [AdminAuditController::class, 'index'])->name('audits.index');
    Route::get('/seo', [AdminSeoController::class, 'index'])->name('seo.index');
    Route::get('/seo/{page}', [AdminSeoController::class, 'edit'])->name('seo.edit');
    Route::post('/seo/{page}', [AdminSeoController::class, 'update'])->name('seo.update');

    Route::resource('blog', \App\Http\Controllers\Admin\BlogPostController::class)->except(['show']);
    Route::post('blog/upload-image', [\App\Http\Controllers\Admin\BlogPostController::class, 'uploadImage'])->name('blog.upload-image');
    Route::get('blog/{id}/comments', [\App\Http\Controllers\Admin\BlogPostController::class, 'comments'])->name('blog.comments');
    Route::post('blog/{id}/comments/{commentId}/approve', [\App\Http\Controllers\Admin\BlogPostController::class, 'approveComment'])->name('blog.comments.approve');
    Route::post('blog/{id}/comments/{commentId}/reject', [\App\Http\Controllers\Admin\BlogPostController::class, 'rejectComment'])->name('blog.comments.reject');
    Route::delete('blog/{id}/comments/{commentId}', [\App\Http\Controllers\Admin\BlogPostController::class, 'destroyComment'])->name('blog.comments.destroy');

    Route::post('admin-notes', [AdminAdminNoteController::class, 'store'])->name('admin-notes.store');

    Route::get('notification-preferences', [AdminNotificationPreferenceController::class, 'index'])->name('notification-preferences.index');
    Route::post('notification-preferences', [AdminNotificationPreferenceController::class, 'update'])->name('notification-preferences.update');

    Route::get('page-settings', [\App\Http\Controllers\Admin\PageSettingController::class, 'index'])->name('page-settings.index');
    Route::get('page-settings/{page}/edit', [\App\Http\Controllers\Admin\PageSettingController::class, 'edit'])->name('page-settings.edit');
    Route::put('page-settings/{page}', [\App\Http\Controllers\Admin\PageSettingController::class, 'update'])->name('page-settings.update');

    Route::get('home-hero', [\App\Http\Controllers\Admin\HomeHeroController::class, 'edit'])->name('home-hero.edit');
    Route::post('home-hero', [\App\Http\Controllers\Admin\HomeHeroController::class, 'update'])->name('home-hero.update');

    Route::get('overview-video', [\App\Http\Controllers\Admin\OverviewVideoController::class, 'index'])->name('overview-video.index');
    Route::post('overview-video', [\App\Http\Controllers\Admin\OverviewVideoController::class, 'update'])->name('overview-video.update');

    Route::get('announcement', [\App\Http\Controllers\Admin\AnnouncementController::class, 'index'])->name('announcement.index');
    Route::post('announcement', [\App\Http\Controllers\Admin\AnnouncementController::class, 'update'])->name('announcement.update');

    Route::get('pricing', [AdminPricingController::class, 'index'])->name('pricing.index');
    Route::post('pricing', [AdminPricingController::class, 'update'])->name('pricing.update');

    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');

    Route::post('profiles/bulk', [AdminProfileController::class, 'bulk'])->name('profiles.bulk');
    Route::post('applications/bulk', [AdminApplicationController::class, 'bulk'])->name('applications.bulk');
    Route::post('blog/bulk', [\App\Http\Controllers\Admin\BlogPostController::class, 'bulk'])->name('blog.bulk');
    Route::post('testimonials/bulk', [\App\Http\Controllers\Admin\TestimonialController::class, 'bulk'])->name('testimonials.bulk');

    Route::get('contact-submissions', [AdminContactSubmissionController::class, 'index'])->name('contact-submissions.index');
    Route::get('contact-submissions/{submission}', [AdminContactSubmissionController::class, 'show'])->name('contact-submissions.show');
    Route::post('contact-submissions/{submission}/reply', [AdminContactSubmissionController::class, 'reply'])->name('contact-submissions.reply');

    Route::get('website-requests', [AdminWebsiteRequestController::class, 'index'])->name('website-requests.index');
    Route::get('website-requests/{websiteRequest}', [AdminWebsiteRequestController::class, 'show'])->name('website-requests.show');
    Route::put('website-requests/{websiteRequest}', [AdminWebsiteRequestController::class, 'update'])->name('website-requests.update');
    Route::delete('website-requests/{websiteRequest}', [AdminWebsiteRequestController::class, 'destroy'])->name('website-requests.destroy');

    Route::prefix('support-tickets')->name('support-tokens.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\SupportTokenController::class, 'index'])->name('index');
        Route::get('/{supportToken}', [\App\Http\Controllers\Admin\SupportTokenController::class, 'show'])->name('show');
        Route::post('/{supportToken}/reply', [\App\Http\Controllers\Admin\SupportTokenController::class, 'reply'])->name('reply');
        Route::post('/{supportToken}/status', [\App\Http\Controllers\Admin\SupportTokenController::class, 'updateStatus'])->name('status');
    });
});

require __DIR__.'/auth.php';

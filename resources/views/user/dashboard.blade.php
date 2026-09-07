@extends('layouts.user')

@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-4">
    {{-- Welcome Header --}}
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-heading font-bold">Welcome, {{ auth()->user()->name }}</h1>
                <p class="text-gray-500 dark:text-white/50 mt-1">
                    @if($profile && $profile->status === 'live')
                        Your portfolio is live. Share it with the world!
                    @elseif($latestApplication && in_array($latestApplication->status, ['submitted', 'under_review']))
                        Your application is being reviewed. We will update you soon.
                    @elseif($profile && $profile->sections->count() > 0 && (!$latestApplication || in_array($latestApplication->status, ['rejected'])))
                        Your profile is ready. Choose a domain and submit your application.
                    @elseif($profile && $profile->sections->count() === 0)
                        Your profile is created. Now add sections to complete it.
                    @elseif(!$profile)
                        Get started by creating your profile.
                    @else
                        Here is what is happening with your portfolio.
                    @endif
                </p>
            </div>
            <div class="flex gap-3">
                @if(!$profile)
                <a href="{{ route('user.profile.create') }}" class="btn-primary text-sm px-5 py-2.5 whitespace-nowrap">Get Started</a>
                @elseif($profile->sections->count() === 0)
                <a href="{{ route('user.profile.edit') }}" class="btn-primary text-sm px-5 py-2.5 whitespace-nowrap">Add Sections</a>
                @elseif($profile->sections->count() > 0 && (!$latestApplication || in_array($latestApplication->status, ['rejected'])))
                <a href="{{ route('user.packages.choose') }}" class="btn-primary text-sm px-5 py-2.5 whitespace-nowrap">Choose Domain</a>
                @elseif($latestApplication && in_array($latestApplication->status, ['approved', 'published']))
                <a href="{{ $profile->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="btn-primary text-sm px-5 py-2.5 whitespace-nowrap">View Portfolio</a>
                @endif
            </div>
        </div>
    </div>

    {{-- Dashboard Guide --}}
    <div class="glass-card p-4 sm:p-5 animate-scale-in">
        <x-user.guide title="Guide" id="dashboard">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-user.guide-panel title="Welcome to Your Dashboard" color="blue">
                    This is your command center. See your portfolio status, next steps, and quick actions all in one place. Check back regularly for updates.
                </x-user.guide-panel>
                <x-user.guide-panel title="Your Progress" color="green">
                    The progress tracker shows where you are in the 6-step setup process: Profile → Sections → Domain → Payment → Design → Live! Complete each step to get your portfolio online.
                </x-user.guide-panel>
            </div>
            <x-user.guide-panel title="Quick Tip" color="gray">
                <strong> New to NasHub?</strong> Start by creating your profile, then add your experience and skills. Once your profile is complete, choose a domain and submit your application. Our team will build your portfolio within 2-3 working days.
            </x-user.guide-panel>
        </x-user.guide>
    </div>

    {{-- Next Step CTA Card --}}
    @php
        $nextStep = null;
        if (!$profile) {
            $nextStep = ['action' => 'Create Profile', 'route' => 'user.profile.create', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'desc' => 'Add your name, profession, and bio to get started.', 'step' => '1 of 6'];
        } elseif ($profile->sections->count() === 0) {
            $nextStep = ['action' => 'Add Sections', 'route' => 'user.profile.edit', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'desc' => 'Add your experience, skills, education, and projects to complete your profile.', 'step' => '2 of 6'];
        } elseif (!$profile->domain_type) {
            $nextStep = ['action' => 'Choose Domain', 'route' => 'user.packages.choose', 'icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9', 'desc' => 'Pick a subdomain or connect your own domain name for your portfolio.', 'step' => '3 of 6'];
        } elseif ($profile->domain_type && !$setupFeePaid) {
            $nextStep = ['action' => 'Complete Payment', 'route' => 'user.packages.choose', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'desc' => 'Complete the domain plan payment before submitting your application.', 'step' => '3 of 6'];
        } elseif ($profile->domain_type && $setupFeePaid && !$latestApplication) {
            $nextStep = ['action' => 'Submit Application', 'route' => 'user.applications.create', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'desc' => 'Choose your website design preferences (type, colors, layout) and submit your application for review.', 'step' => '4 of 6'];
        } elseif ($latestApplication && $latestApplication->status === 'revision_requested') {
            $nextStep = ['action' => 'Review & Fix', 'route' => 'user.profile.edit', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'desc' => 'The admin left notes on your application. Make the requested changes and resubmit.', 'step' => 'Revision Needed', 'urgent' => true];
        } elseif ($latestApplication && $latestApplication->status === 'rejected') {
            $nextStep = ['action' => 'Fix & Reapply', 'route' => 'user.profile.edit', 'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'desc' => 'Your application was not approved. Check the feedback, update your profile, and try again.', 'step' => 'Reapplying', 'urgent' => true];
        } elseif ($latestApplication && in_array($latestApplication->status, ['submitted', 'under_review'])) {
            $nextStep = ['action' => 'View Status', 'route' => 'user.applications.index', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'desc' => 'Our team is reviewing your application. We will update you within 2-3 working days.', 'step' => 'Under Review', 'passive' => true];
        } elseif ($profile && in_array($profile->status, ['live', 'published'])) {
            $nextStep = ['action' => 'View Portfolio', 'route' => null, 'url' => $profile->portfolio_url, 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'desc' => 'Your portfolio is live! Share it with employers, clients, and on social media.', 'step' => 'Live!', 'celebrate' => true];
        }
    @endphp

    @if($nextStep)
    <div class="animate-slide-up">
        <div class="glass-card p-4 sm:p-5 {{ isset($nextStep['urgent']) ? 'border-l-4 border-l-red-500' : (isset($nextStep['celebrate']) ? 'border-l-4 border-l-green-500' : (isset($nextStep['passive']) ? 'border-l-4 border-l-yellow-500' : 'border-l-4 border-l-orange-500')) }}">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-start gap-4 min-w-0">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0
                        @if(isset($nextStep['urgent'])) bg-red-500/15
                        @elseif(isset($nextStep['celebrate'])) bg-green-500/15
                        @elseif(isset($nextStep['passive'])) bg-yellow-500/15
                        @else bg-orange-500/15 @endif">
                        <svg class="w-6 h-6
                            @if(isset($nextStep['urgent'])) text-red-400
                            @elseif(isset($nextStep['celebrate'])) text-green-400
                            @elseif(isset($nextStep['passive'])) text-yellow-400
                            @else text-orange-400 @endif"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $nextStep['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-semibold uppercase tracking-wider
                                @if(isset($nextStep['urgent'])) text-red-400
                                @elseif(isset($nextStep['celebrate'])) text-green-400
                                @elseif(isset($nextStep['passive'])) text-yellow-400
                                @else text-orange-400 @endif">
                                {{ $nextStep['step'] }}
                            </span>
                            @if(isset($nextStep['urgent']))
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-500/20 text-red-400 animate-pulse">ATTENTION</span>
                            @elseif(isset($nextStep['celebrate']))
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-500/20 text-green-400">🎉</span>
                            @endif
                        </div>
                        <h2 class="text-base sm:text-lg font-bold mt-0.5">
                            @if(isset($nextStep['urgent'])) Action Required
                            @elseif(isset($nextStep['celebrate'])) Congratulations!
                            @elseif(isset($nextStep['passive'])) In Progress
                            @else Next Step @endif
                        </h2>
                        <p class="text-sm text-gray-500 dark:text-white/50 mt-1 max-w-lg">{{ $nextStep['desc'] }}</p>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    @if($nextStep['route'])
                    <a href="{{ route($nextStep['route']) }}"
                       class="btn-primary text-sm px-6 py-2.5 whitespace-nowrap inline-flex items-center gap-2 group
                           @if(isset($nextStep['urgent'])) bg-red-500 hover:bg-red-600 @endif
                           @if(isset($nextStep['celebrate'])) bg-green-500 hover:bg-green-600 @endif">
                        {{ $nextStep['action'] }}
                        <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    @elseif(isset($nextStep['url']))
                    <a href="{{ $nextStep['url'] }}" target="_blank" rel="noopener noreferrer"
                       class="btn-primary text-sm px-6 py-2.5 whitespace-nowrap inline-flex items-center gap-2 group bg-green-500 hover:bg-green-600">
                        {{ $nextStep['action'] }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Status Overview Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 sm:gap-3">
        <div class="glass-card p-4 sm:p-5 animate-slide-up stagger-1">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide truncate">Profile</p>
                    <p class="text-xs sm:text-sm font-semibold mt-0.5 truncate {{ $profile ? 'text-green-400' : 'text-gray-400' }}">{{ $profile ? 'Created' : 'Not Started' }}</p>
                    @if($profile)
                    <p class="text-[10px] sm:text-[11px] mt-0.5 {{ $hasResume ? 'text-green-400' : 'text-yellow-400' }}">{{ $hasResume ? 'Resume uploaded' : 'No resume' }}</p>
                    <p class="text-[10px] sm:text-[11px] {{ $totalMediaFiles > 0 ? 'text-blue-400' : 'text-gray-500' }}">{{ $totalMediaFiles }} media file(s)</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="glass-card p-4 sm:p-5 animate-slide-up stagger-2">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide truncate">Application</p>
                    <p class="text-xs sm:text-sm font-semibold mt-0.5 truncate capitalize {{ $latestApplication ? ($latestApplication->status === 'approved' || $latestApplication->status === 'published' ? 'text-green-400' : ($latestApplication->status === 'revision_requested' || $latestApplication->status === 'rejected' ? 'text-red-400' : 'text-orange-400')) : 'text-gray-400' }}">{{ $latestApplication ? str_replace('_', ' ', $latestApplication->status) : 'None' }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4 sm:p-5 animate-slide-up stagger-3">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide truncate">Pending Updates</p>
                    <p class="text-xs sm:text-sm font-semibold mt-0.5 truncate {{ $pendingUpdateRequests > 0 ? 'text-yellow-400' : 'text-green-400' }}">{{ $pendingUpdateRequests > 0 ? $pendingUpdateRequests . ' Pending' : 'None' }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4 sm:p-5 animate-slide-up stagger-4">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8M8 14h5M9 3h6a2 2 0 012 2v1h1a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h1V5a2 2 0 012-2z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide truncate">Open Tickets</p>
                    <p class="text-xs sm:text-sm font-semibold mt-0.5 truncate {{ $openTickets > 0 ? 'text-yellow-400' : 'text-green-400' }}">{{ $openTickets > 0 ? $openTickets . ' Open' : 'None' }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4 sm:p-5 animate-slide-up stagger-5">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-orange-500/20 to-amber-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide truncate">Domain</p>
                    <p class="text-xs sm:text-sm font-semibold mt-0.5 truncate {{ $profile && $profile->portfolio_url ? 'text-green-400' : 'text-gray-400' }}">{{ $profile && $profile->portfolio_url ? 'Active' : 'Not Set' }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card p-4 sm:p-5 animate-slide-up stagger-6">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide truncate">Portfolio Views</p>
                    <p class="text-xs sm:text-sm font-semibold mt-0.5 truncate {{ $totalPortfolioViews > 0 ? 'text-blue-400' : 'text-gray-400' }}">{{ $totalPortfolioViews > 0 ? number_format($totalPortfolioViews) : 'No views' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Refer & Earn --}}
    <div class="glass-card p-4 sm:p-5 animate-slide-up" x-data="{ copiedCode: false, copiedLink: false }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold">Refer &amp; Earn</h2>
                    <p class="text-xs text-gray-500 dark:text-white/40">Invite friends to NasHub and earn credit towards your hosting.</p>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <div class="text-right">
                    <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide">Available Credit</p>
                    <p class="text-lg sm:text-xl font-bold text-pink-400">{{ '£' . number_format($referralBalance / 100, 2) }}</p>
                </div>
                @if(!$referralEnabled)
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-yellow-500/15 text-yellow-400 whitespace-nowrap">Coming soon</span>
                @endif
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide mb-1.5">Your Referral Code</p>
                <div class="flex items-center gap-2 glass rounded-xl px-3 sm:px-4 py-3">
                    <span class="text-sm sm:text-base font-mono font-bold tracking-widest">{{ $referralCode }}</span>
                    <button @click="navigator.clipboard.writeText('{{ $referralCode }}'); copiedCode = true; setTimeout(() => copiedCode = false, 2000);" class="ml-auto p-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 hover:text-orange-500 flex-shrink-0" title="Copy code">
                        <svg x-show="!copiedCode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <svg x-show="copiedCode" class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/></svg>
                        <span x-show="copiedCode" class="text-xs text-green-400 ml-1" x-text="'Copied!'"></span>
                    </button>
                </div>
            </div>
            <div>
                <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide mb-1.5">Your Referral Link</p>
                <div class="flex items-center gap-2 glass rounded-xl px-3 sm:px-4 py-3 min-w-0">
                    <span class="text-xs sm:text-sm text-gray-500 dark:text-white/50 truncate">{{ $referralLink }}</span>
                    <button @click="navigator.clipboard.writeText('{{ $referralLink }}'); copiedLink = true; setTimeout(() => copiedLink = false, 2000);" class="ml-auto p-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 hover:text-orange-500 flex-shrink-0" title="Copy link">
                        <svg x-show="!copiedLink" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <svg x-show="copiedLink" class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/></svg>
                        <span x-show="copiedLink" class="text-xs text-green-400 ml-1" x-text="'Copied!'"></span>
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold">Your Referrals</h3>
                <span class="text-xs text-gray-500 dark:text-white/40">{{ $referrals->count() }} total</span>
            </div>

            @if($referrals->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-black/5 dark:border-white/5">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[10px] sm:text-xs uppercase tracking-wider text-gray-500 dark:text-white/40 bg-black/5 dark:bg-white/5">
                            <th class="px-3 sm:px-4 py-3">Referral</th>
                            <th class="px-3 sm:px-4 py-3">Date</th>
                            <th class="px-3 sm:px-4 py-3 text-right">Reward</th>
                            <th class="px-3 sm:px-4 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5 dark:divide-white/5">
                        @foreach($referrals as $referral)
                        <tr>
                            <td class="px-3 sm:px-4 py-3 min-w-0">
                                @if($referral->referredUser)
                                <p class="font-medium truncate">{{ $referral->referredUser->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-white/40 truncate">{{ $referral->referredUser->email }}</p>
                                @else
                                <p class="text-gray-500 dark:text-white/40">Referral</p>
                                @endif
                            </td>
                            <td class="px-3 sm:px-4 py-3 whitespace-nowrap text-xs text-gray-500 dark:text-white/40">{{ $referral->created_at->format('d M Y') }}</td>
                            <td class="px-3 sm:px-4 py-3 text-right whitespace-nowrap text-sm font-medium">{{ $referral->reward_amount !== null ? '£' . number_format($referral->reward_amount / 100, 2) : '—' }}</td>
                            <td class="px-3 sm:px-4 py-3 text-right whitespace-nowrap">
                                @php
                                    $badge = match($referral->status) {
                                        'pending_verification' => ['Pending verification', 'bg-yellow-500/15 text-yellow-400'],
                                        'rewarded_pending_hold' => ['On hold', 'bg-blue-500/15 text-blue-400'],
                                        'rewarded' => ['Rewarded', 'bg-green-500/15 text-green-400'],
                                        'expired' => ['Expired', 'bg-gray-500/15 text-gray-400'],
                                        'cancelled' => ['Cancelled', 'bg-gray-500/15 text-gray-400'],
                                        default => [ucfirst(str_replace('_', ' ', $referral->status)), 'bg-gray-500/15 text-gray-400'],
                                    };
                                @endphp
                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-semibold {{ $badge[1] }}" title="{{ $referral->status === 'rewarded_pending_hold' && $referral->hold_until ? 'Unlocks ' . $referral->hold_until->format('d M Y') : '' }}">{{ $badge[0] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-8 rounded-xl border border-dashed border-black/10 dark:border-white/10">
                <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <p class="text-sm text-gray-500 dark:text-white/50">No referrals yet</p>
                <p class="text-xs text-gray-500 dark:text-white/40 mt-1">Share your code or link to get started.</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Subscription & Billing Status --}}
    @if($profile && $profile->domain_type)
    <div class="animate-slide-up">
        <div class="glass-card p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500/20 to-green-500/20 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <div>
                        <p class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40 uppercase tracking-wide">Billing & Plan</p>
                        <p class="text-sm font-semibold">{{ $currentPlan }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-6 text-sm">
                    @if($nextPaymentDate)
                    <div>
                        <span class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40">Next Payment</span>
                        <p class="text-xs sm:text-sm font-semibold {{ $subscriptionStatus === 'overdue' ? 'text-red-400' : '' }}">
                            {{ $nextPaymentDate->format('d M Y') }}
                            @if($subscriptionStatus === 'overdue')
                            <span class="text-red-400 text-[10px] ml-1">(Overdue)</span>
                            @endif
                        </p>
                    </div>
                    @if($maintenanceAmount)
                    <div class="text-right">
                        <span class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40">Amount</span>
                        <p class="text-xs sm:text-sm font-semibold">{{ '£' . number_format($maintenanceAmount / 100, 2) }}</p>
                    </div>
                    @endif
                    @else
                    <div>
                        <span class="text-[10px] sm:text-xs text-gray-500 dark:text-white/40">Status</span>
                        <p class="text-xs sm:text-sm font-semibold text-green-400">Active</p>
                    </div>
                    @endif
                    <a href="{{ route('user.packages.choose') }}" class="text-xs text-orange-400 hover:underline flex-shrink-0">Manage →</a>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Status Alerts --}}
    @if($latestApplication && $latestApplication->status === 'revision_requested')
    <div class="glass bg-purple-500/10 border border-purple-500/20 p-5 rounded-2xl">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-purple-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-purple-400">Revision Requested</h3>
                <p class="text-sm text-purple-700 dark:text-purple-200/70 mt-1">The admin has asked you to make changes to your profile.</p>
                @if($latestApplication->admin_notes)
                <div class="mt-3 p-3 bg-purple-500/10 rounded-lg text-sm text-purple-800 dark:text-purple-200/80">
                    <strong>Notes:</strong> {{ $latestApplication->admin_notes }}
                </div>
                @endif
                <a href="{{ route('user.profile.edit') }}" class="inline-block mt-3 text-sm text-purple-400 hover:underline font-medium">Edit Profile & Resubmit →</a>
            </div>
        </div>
    </div>
    @endif

    @if($latestApplication && $latestApplication->status === 'rejected')
    <div class="glass bg-red-500/10 border border-red-500/20 p-5 rounded-2xl">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-red-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-red-400">Application Rejected</h3>
                <p class="text-sm text-red-700 dark:text-red-200/70 mt-1">Your application was not approved. Review the notes and fix your profile.</p>
                @if($latestApplication->admin_notes)
                <div class="mt-3 p-3 bg-red-500/10 rounded-lg text-sm text-red-800 dark:text-red-200/80">
                    <strong>Notes:</strong> {{ $latestApplication->admin_notes }}
                </div>
                @endif
                <a href="{{ route('user.profile.edit') }}" class="inline-block mt-3 text-sm text-red-400 hover:underline font-medium">Fix Profile & Reapply →</a>
            </div>
        </div>
    </div>
    @endif

    @if($profile && in_array($profile->status, ['live', 'published']))
    <div class="glass bg-green-500/10 border border-green-500/20 p-4 sm:p-5 rounded-2xl" x-data="{
        copied: false,
        shareUrl: '{{ $profile->portfolio_url }}',
        init() {
            if (window.innerWidth < 640 || this.$el.querySelector('[x-init]')) return;
            if (sessionStorage.getItem('confetti_done')) return;
            sessionStorage.setItem('confetti_done', '1');
            const canvas = document.createElement('canvas');
            canvas.id = 'confetti-canvas';
            canvas.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:9999';
            document.body.appendChild(canvas);
            const ctx = canvas.getContext('2d');
            let W, H;
            const pieces = [];
            const colors = ['#d44a26','#f27c5a','#f6a588','#facc15','#4ade80','#60a5fa','#a78bfa'];

            function resize() { W = canvas.width = window.innerWidth; H = canvas.height = window.innerHeight; }
            window.addEventListener('resize', resize);
            resize();

            for (let i = 0; i < 60; i++) {
                pieces.push({
                    x: Math.random() * W, y: Math.random() * -H,
                    w: Math.random() * 8 + 4, h: Math.random() * 4 + 2,
                    vx: (Math.random() - 0.5) * 4, vy: Math.random() * 3 + 2,
                    color: colors[Math.floor(Math.random() * colors.length)],
                    rot: Math.random() * 360, rv: (Math.random() - 0.5) * 8,
                    opacity: 1,
                });
            }

            let frame = 0;
            function animate() { frame++; ctx.clearRect(0, 0, W, H); let alive = false; pieces.forEach(p => { p.x += p.vx; p.vy += 0.08; p.y += p.vy; p.rot += p.rv; if (frame > 80) p.opacity -= 0.008; if (p.opacity > 0) { alive = true; ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.rot * Math.PI / 180); ctx.globalAlpha = Math.max(0, p.opacity); ctx.fillStyle = p.color; ctx.fillRect(-p.w/2, -p.h/2, p.w, p.h); ctx.restore(); } }); if (alive) requestAnimationFrame(animate); else { canvas.remove(); } }
            animate();
        }
    }">
        <div class="flex flex-col sm:flex-row gap-4 sm:gap-5">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-green-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-base sm:text-lg font-bold text-green-400">Your Portfolio is Live! 🎉</h3>
                <p class="text-sm text-green-700 dark:text-green-200/70 mt-1">Share your portfolio link with employers, clients, and on social media.</p>
                <div class="mt-4 flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 flex items-center gap-2 glass rounded-xl px-3 sm:px-4 py-3 min-w-0">
                        <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <span class="text-sm font-medium text-green-700 dark:text-green-300 truncate">{{ $profile->portfolio_url }}</span>
                    </div>
                    <button @click="navigator.clipboard.writeText(shareUrl); copied = true; setTimeout(() => copied = false, 2000);" class="btn-primary text-sm px-5 py-3 whitespace-nowrap bg-green-500 hover:bg-green-600 flex items-center gap-2 flex-shrink-0 justify-center">
                        <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <svg x-show="copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="copied ? 'Copied!' : 'Copy Link'"></span>
                    </button>
                </div>
                <div class="flex flex-wrap items-center gap-1.5 mt-3">
                    <span class="text-xs text-green-700/60 dark:text-green-300/60 mr-1">Share on:</span>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($profile->portfolio_url) }}" target="_blank" rel="noopener noreferrer" class="p-2 sm:p-2.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition text-green-400" title="Share on LinkedIn">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=Check%20out%20my%20portfolio!&url={{ urlencode($profile->portfolio_url) }}" target="_blank" rel="noopener noreferrer" class="p-2 sm:p-2.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition text-green-400" title="Share on Twitter/X">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($profile->portfolio_url) }}" target="_blank" rel="noopener noreferrer" class="p-2 sm:p-2.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition text-green-400" title="Share on Facebook">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode('Check out my portfolio: ' . $profile->portfolio_url) }}" target="_blank" rel="noopener noreferrer" class="p-2 sm:p-2.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition text-green-400" title="Share on WhatsApp">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                    <a href="mailto:?subject=My%20Portfolio&body=Check%20out%20my%20portfolio:%20{{ urlencode($profile->portfolio_url) }}" class="p-2 sm:p-2.5 rounded-lg bg-green-500/10 hover:bg-green-500/20 transition text-green-400" title="Share via Email">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($profile && $profile->status === 'pending_review' && $latestApplication && in_array($latestApplication->status, ['submitted', 'under_review']))
    <div class="glass bg-yellow-500/10 border border-yellow-500/20 p-5 rounded-2xl">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-yellow-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-yellow-400">Under Review</h3>
                <p class="text-sm text-yellow-700 dark:text-yellow-200/70 mt-1">Our team is building your portfolio. This usually takes 2 to 3 working days.</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Progress Tracker --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="glass-card p-6">
                <h2 class="text-lg font-semibold mb-5">Your Progress</h2>
                <div class="space-y-4">
                    @php
                        $hasDesign = $latestApplication && !is_null($latestApplication->design_preferences);
                        $steps = [
                            ['label' => 'Create Profile', 'done' => (bool) $profile, 'route' => 'user.profile.create', 'action' => 'Start'],
                            ['label' => 'Add Sections', 'done' => $profile && $profile->sections->count() > 0, 'route' => 'user.profile.edit', 'action' => 'Add'],
                            ['label' => 'Choose Domain & Pay', 'done' => (bool) ($profile && $profile->domain_type && $setupFeePaid), 'route' => 'user.packages.choose', 'action' => 'Choose'],
                            ['label' => 'Website Design & Submit',
                             'done' => (bool) $latestApplication,
                             'in_progress' => false,
                             'route' => 'user.applications.create', 'action' => 'Submit'],
                            ['label' => 'Application Review',
                             'done' => (bool) ($latestApplication && in_array($latestApplication->status, ['approved', 'published'])),
                             'in_progress' => $latestApplication && in_array($latestApplication->status, ['submitted', 'under_review']),
                             'rejected' => $latestApplication && $latestApplication->status === 'rejected',
                             'route' => null, 'action' => ''],
                            ['label' => 'Portfolio Published', 'done' => $profile && in_array($profile->status, ['live', 'published']), 'route' => null, 'action' => 'View'],
                        ];
                    @endphp

                    @foreach($steps as $i => $step)
                    @php
                        $circleClass = $step['done'] ? 'bg-green-500 text-white' : (isset($step['in_progress']) && $step['in_progress'] ? 'bg-yellow-500 text-white' : (isset($step['rejected']) && $step['rejected'] ? 'bg-red-500 text-white' : 'bg-gray-500/30 text-gray-400'));
                        $textClass = $step['done'] ? 'text-green-400' : (isset($step['in_progress']) && $step['in_progress'] ? 'text-yellow-400' : (isset($step['rejected']) && $step['rejected'] ? 'text-red-400' : 'text-gray-400'));
                        $barClass = $step['done'] ? 'bg-green-500 w-full' : (isset($step['in_progress']) && $step['in_progress'] ? 'bg-yellow-500 w-2/3' : (isset($step['rejected']) && $step['rejected'] ? 'bg-red-500 w-1/3' : 'bg-gray-500/30 w-0'));
                    @endphp
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 {{ $circleClass }}">
                            @if($step['done'])
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            @elseif(isset($step['in_progress']) && $step['in_progress'])
                            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            @else
                            <span class="text-sm font-bold">{{ $i + 1 }}</span>
                            @endif
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium {{ $textClass }}">{{ $step['label'] }}</h3>
                                @if(!$step['done'] && $step['route'] && !(isset($step['in_progress']) && $step['in_progress']))
                                <a href="{{ route($step['route']) }}" class="text-xs text-orange-400 hover:underline">{{ $step['action'] }} →</a>
                                @elseif($step['done'] && $step['label'] === 'Portfolio Published' && $profile->portfolio_url)
                                <a href="{{ $profile->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="text-xs text-green-400 hover:underline">View →</a>
                                @endif
                            </div>
                            <div class="mt-2 h-1.5 bg-gray-500/20 rounded-full overflow-hidden">
                                <div class="h-full {{ $barClass }} transition-all duration-500"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Column: Quick Actions & Recent Payments --}}
        <div class="space-y-4">
            <div class="glass-card p-5">
                <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
                <div class="space-y-3">
                    @php
                        $hasDomain = $profile && $profile->domain_type && ($profile->slug || $profile->custom_domain);
                        $actions = [
                            ['route' => 'user.profile.edit', 'label' => $profile ? 'Edit Profile' : 'Create Profile', 'desc' => $profile ? 'Update your details' : 'Start your portfolio', 'bg' => 'bg-blue-500/10', 'bgHover' => 'hover:bg-blue-500/20', 'iconBg' => 'bg-blue-500/20', 'text' => 'text-blue-400', 'icon' => $profile ? 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z' : 'M12 4v16m8-8H4'],
                            ['route' => 'user.packages.choose', 'label' => 'My Plan', 'desc' => 'Choose or view your domain', 'bg' => 'bg-orange-500/10', 'bgHover' => 'hover:bg-orange-500/20', 'iconBg' => 'bg-orange-500/20', 'text' => 'text-orange-400', 'icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'],
                            ['route' => 'user.applications.index', 'label' => 'Applications', 'desc' => 'View your application status', 'bg' => 'bg-green-500/10', 'bgHover' => 'hover:bg-green-500/20', 'iconBg' => 'bg-green-500/20', 'text' => 'text-green-400', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            $hasDomain ? ['route' => 'user.update-requests.create', 'label' => 'Request Update', 'desc' => 'Request changes to your portfolio', 'bg' => 'bg-yellow-500/10', 'bgHover' => 'hover:bg-yellow-500/20', 'iconBg' => 'bg-yellow-500/20', 'text' => 'text-yellow-400', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'] : null,
                            ['route' => 'user.media.index', 'label' => 'Manage Media', 'desc' => 'Upload images and files', 'bg' => 'bg-pink-500/10', 'bgHover' => 'hover:bg-pink-500/20', 'iconBg' => 'bg-pink-500/20', 'text' => 'text-pink-400', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                            ['route' => 'user.payments.index', 'label' => 'Payments', 'desc' => 'View payment history', 'bg' => 'bg-cyan-500/10', 'bgHover' => 'hover:bg-cyan-500/20', 'iconBg' => 'bg-cyan-500/20', 'text' => 'text-cyan-400', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                        ];
                    @endphp
                    @foreach(array_filter($actions) as $a)
                    <a href="{{ route($a['route']) }}" class="flex items-center gap-3 p-3.5 rounded-xl {{ $a['bg'] }} {{ $a['bgHover'] }} transition-colors group">
                        <div class="w-9 h-9 rounded-lg {{ $a['iconBg'] }} flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-4 h-4 {{ $a['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $a['icon'] }}"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium">{{ $a['label'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-white/40">{{ $a['desc'] }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            @if($recentPayments->count() > 0)
            <div class="glass-card p-5">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Recent Payments</h2>
                    <a href="{{ route('user.payments.index') }}" class="text-xs text-orange-400 hover:underline">View All →</a>
                </div>
                <div class="space-y-3">
                    @foreach($recentPayments as $payment)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-500/5">
                        <div>
                            <p class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $payment->type) }}</p>
                            <p class="text-xs text-gray-500 dark:text-white/40">{{ $payment->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold">{{ $payment->getFormattedAmount() }}</p>
                            <span class="px-2 py-0.5 rounded-full text-xs
                                @if($payment->status === 'completed') bg-green-500/20 text-green-400
                                @elseif($payment->status === 'pending') bg-yellow-500/20 text-yellow-400
                                @else bg-red-500/20 text-red-400 @endif">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Support Tickets --}}
            <div class="glass-card p-5">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Support Tickets</h2>
                    <a href="{{ route('user.support-tokens.index') }}" class="text-xs text-orange-400 hover:underline">View All →</a>
                </div>
                @if($recentTickets->count() > 0)
                <div class="space-y-3">
                    @foreach($recentTickets as $ticket)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-500/5">
                        <div class="min-w-0">
                            <p class="text-sm font-medium truncate">{{ $ticket->subject }}</p>
                            <p class="text-xs text-gray-500 dark:text-white/40">{{ $ticket->token_number }} · {{ $ticket->created_at->format('d M Y') }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-xs flex-shrink-0 ml-2
                            @if($ticket->status === 'open') bg-blue-500/20 text-blue-400
                            @elseif($ticket->status === 'in_progress') bg-yellow-500/20 text-yellow-400
                            @elseif($ticket->status === 'resolved') bg-green-500/20 text-green-400
                            @else bg-gray-500/20 text-gray-400 @endif">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-6">
                    <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h8M8 14h5M9 3h6a2 2 0 012 2v1h1a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h1V5a2 2 0 012-2z"/>
                    </svg>
                    <p class="text-sm text-gray-500 dark:text-white/50">No support tickets</p>
                    <a href="{{ route('user.support-tokens.create') }}" class="text-xs text-orange-400 hover:underline mt-1 inline-block">Create a Ticket →</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.frontend')

@section('title', 'NasHub - Professional Portfolio Websites Made Simple')
@section('meta_description', 'Get a professional portfolio website built for you. No coding, no design skills needed. Just fill in a form and we handle everything.')

@section('content')
{{-- Hero Section --}}
@php
$c = $siteContent['home'] ?? [];
$heroDefaults = [
    'hero_title_line1' => 'Your Portfolio,',
    'hero_title_highlight' => 'Built For You',
    'hero_description' => 'A done-for-you portfolio service. Fill in your details, we hand-craft your site, and you get a live link in 2-3 days. No coding, no design — just results.',
];
foreach ($heroDefaults as $heroKey => $heroDefault) {
    if (trim($c[$heroKey] ?? '') === '') {
        $c[$heroKey] = $heroDefault;
    }
}
$heroLight = $c['hero_background_light'] ?? null;
$heroDark = $c['hero_background_dark'] ?? null;
$hasHeroImage = !empty($heroLight) || !empty($heroDark);
@endphp
<section id="hero" class="relative flex items-center pt-0 sm:pt-16 pb-10 sm:pb-28 overflow-hidden">
    <div class="absolute inset-0 z-0">
        @if($hasHeroImage)
        @if($heroLight)
        <img src="{{ asset($heroLight) }}" alt="" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 {{ $heroDark ? 'opacity-100 dark:opacity-0' : 'opacity-100' }}" loading="eager">
        @endif
        @if($heroDark)
        <img src="{{ asset($heroDark) }}" alt="" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 {{ $heroLight ? 'opacity-0 dark:opacity-100' : 'opacity-100' }}" loading="eager">
        @endif
        @endif

        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-orange-500/6 rounded-full blur-[180px] animate-pulse-glow"></div>
        <div class="absolute top-1/3 left-1/4 w-[400px] h-[400px] bg-amber-500/4 rounded-full blur-[120px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[140px] animate-float-delay"></div>

        <div class="absolute inset-0 bg-grid opacity-[0.015]" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M 60 0 L 0 0 0 60' fill='none' stroke='rgba(255,255,255,0.06)' stroke-width='0.5'/%3E%3C/svg%3E&quot;); background-size: 60px 60px;"></div>

        @if($hasHeroImage)
        <div class="absolute inset-0 bg-gradient-to-b from-white/80 via-white/30 to-white/90 dark:from-black/80 dark:via-black/40 dark:to-black/90 transition-colors duration-700"></div>
        @endif
    </div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 sm:gap-14 lg:gap-20 items-center">
            <div class="max-w-xl relative">
                {{-- Text Background Glow --}}
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[150%] h-[150%] bg-white/40 dark:bg-orange-500/10 rounded-[100%] blur-3xl pointer-events-none -z-10"></div>
                
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold mb-4 sm:mb-6 tracking-tight text-gray-800 dark:text-white leading-[1.15] sm:leading-[1.05] text-center sm:text-left animate-slide-up stagger-1 relative z-10 font-heading" style="opacity: 0;">
                    {{ $c['hero_title_line1'] ?? 'Your Portfolio,' }}<br>
                    <span class="text-gradient inline-block animate-gradient-shift">{{ $c['hero_title_highlight'] ?? 'Built For You' }}</span>
                </h1>

                <p class="text-sm sm:text-lg text-gray-500 dark:text-white/50 mb-5 sm:mb-10 leading-relaxed max-w-lg text-center sm:text-left mx-auto sm:mx-0 animate-slide-up stagger-2" style="opacity: 0;">
                    {{ $c['hero_description'] ?? 'A done-for-you portfolio service. Fill in your details, we hand-craft your site, and you get a live link in 2-3 days. No coding, no design — just results.' }}
                </p>

                <div class="flex flex-col sm:flex-row gap-2.5 sm:gap-3 animate-slide-up stagger-3" style="opacity: 0;">
                    <a href="{{ route('register') }}" class="group relative inline-flex items-center justify-center gap-2 w-full sm:w-auto px-5 sm:px-8 py-3 sm:py-3.5 bg-orange-500 text-white font-medium rounded-xl overflow-hidden transition-all duration-300 hover:bg-orange-600 hover:shadow-[0_8px_32px_rgba(212,74,38,0.35)] active:scale-[0.98]">
                        <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-orange-400 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        <span class="relative">{{ $c['hero_cta_primary'] ?? 'Get Started' }}</span>
                        <svg class="relative w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="{{ route('showcase') }}" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-5 sm:px-8 py-3 sm:py-3.5 glass-strong text-gray-700 dark:text-white/80 font-medium rounded-xl border border-white/5 hover:border-orange-500/20 hover:text-orange-400 transition-all duration-300">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        {{ $c['hero_cta_secondary'] ?? 'View Examples' }}
                    </a>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-8 mt-6 sm:mt-12 animate-slide-up stagger-4" style="opacity: 0;">
                    <div class="flex justify-center sm:justify-start -space-x-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-orange-400 to-amber-500 flex items-center justify-center text-white font-bold text-[10px] sm:text-xs border-2 border-white dark:border-[#0a0a0a]">JM</div>
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold text-[10px] sm:text-xs border-2 border-white dark:border-[#0a0a0a]">ST</div>
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-bold text-[10px] sm:text-xs border-2 border-white dark:border-[#0a0a0a]">DC</div>
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gradient-to-br from-pink-400 to-rose-500 flex items-center justify-center text-white font-bold text-[10px] sm:text-xs border-2 border-white dark:border-[#0a0a0a]">ER</div>
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold text-[10px] sm:text-xs border-2 border-white dark:border-[#0a0a0a]">+</div>
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="text-xs sm:text-sm font-semibold text-gray-800 dark:text-white">Trusted by <span class="text-orange-400">200+</span> professionals</p>
                        <div class="flex items-center justify-center sm:justify-start gap-1 mt-0.5">
                            <div class="flex">
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            </div>
                            <span class="text-[10px] sm:text-xs text-gray-400 dark:text-white/30">4.9 avg rating</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-3 sm:gap-x-6 gap-y-1.5 mt-4 sm:mt-8 text-xs sm:text-sm text-gray-400 dark:text-white/30 animate-slide-up stagger-5" style="opacity: 0;">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-orange-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        {{ $c['feature_secure'] ?? 'Secure & Private' }}
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-orange-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $c['feature_delivery'] ?? '2-3 Day Delivery' }}
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-orange-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        {{ $c['feature_cancel'] ?? 'Cancel Anytime' }}
                    </div>
                </div>
            </div>

            <div class="hidden lg:flex justify-center animate-scale-in" style="opacity: 0;">
                <div class="relative">
                    <div class="absolute -top-6 -right-6 w-32 h-32 bg-orange-500/10 rounded-full blur-[60px] animate-pulse-glow"></div>
                    <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-amber-500/8 rounded-full blur-[70px] animate-pulse-glow" style="animation-delay: 2s;"></div>

                    <div class="glass-strong rounded-3xl p-8 border border-white/5 shadow-2xl shadow-orange-500/5 relative">
                        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-white/5">
                            <div class="w-12 h-12 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-orange-500/20">N</div>
                            <div>
                                <p class="text-gray-800 dark:text-white font-medium">Your Portfolio, Ready in Days</p>
                                <p class="text-sm text-gray-500 dark:text-white/40">Pick the plan that fits you</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="p-5 glass rounded-2xl hover:bg-orange-500/[0.03] transition-colors duration-300">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-white/40">NasHub Subdomain</p>
                                        <p class="text-xs text-orange-400 font-mono mt-1">yourname.nashub.uk</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-2xl font-bold text-gray-800 dark:text-white">£10</span>
                                        <p class="text-[11px] text-gray-400 dark:text-white/30">setup + <span class="text-green-400">3mo free</span></p>
                                        <p class="text-[10px] text-gray-400 dark:text-white/30">then £12/yr (just £1/mo)</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-5 glass rounded-2xl border border-orange-500/25 bg-orange-500/[0.03] relative">
                                <div class="absolute -top-2.5 right-4 px-2.5 py-0.5 bg-orange-500 text-white text-[10px] font-semibold rounded-full">Popular</div>
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-white/40">Custom Domain</p>
                                        <p class="text-xs text-orange-400 font-mono mt-1">yourname.com</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-2xl font-bold text-gray-800 dark:text-white">£12</span>
                                        <p class="text-[11px] text-gray-400 dark:text-white/30">setup + <span class="text-green-400">3mo free</span></p>
                                        <p class="text-[10px] text-gray-400 dark:text-white/30">then £5/mo or £50/yr</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-white/5 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-white/40">
                                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    1 free update every month
                                </div>
                                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-white/40">
                                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Cancel anytime
                                </div>
                            </div>
                        </div>

                        <div class="-mx-8 mt-5 px-8 py-4 bg-gradient-to-r from-orange-500/[0.07] to-amber-500/[0.07] border-y border-orange-500/10">
                            <div class="flex items-center justify-center gap-3">
                                <div class="relative">
                                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="text-left">
                                    <p class="text-xs text-orange-400/60 uppercase tracking-wider font-medium">Delivery time</p>
                                    <p class="text-base font-bold text-orange-400">2-3 working days</p>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('pricing') }}" class="mt-5 w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-orange-500/10 border border-orange-500/20 text-orange-400 font-medium rounded-xl hover:bg-orange-500/20 transition-all duration-300 text-sm">
                            Full pricing details
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Overview Video --}}
@if(!empty($siteSettings['overview_video_enabled']) && !empty($siteSettings['overview_video_url']))
@php
    $ovUrl = $siteSettings['overview_video_url'];
    $ovVideoId = null;
    if (preg_match('/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $ovUrl, $ovMatch)) {
        $ovVideoId = $ovMatch[1];
    }
@endphp
@if($ovVideoId)
<section class="py-8 sm:py-14 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-orange-500/4 rounded-full blur-[150px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-12 animate-slide-up" style="opacity: 0;">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">{{ $siteSettings['overview_video_eyebrow'] ?? 'See It In Action' }}</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight">{{ $siteSettings['overview_video_heading_part1'] ?? 'How NasHub' }} <span class="text-gradient">{{ $siteSettings['overview_video_heading_part2'] ?? 'Works For You' }}</span></h2>
            <p class="text-base sm:text-xl text-gray-500 dark:text-white/40 mt-3 sm:mt-4 max-w-2xl mx-auto">{{ $siteSettings['overview_video_description'] ?? 'Watch how easy it is to get your own professional portfolio website — no coding required' }}</p>
        </div>

        <div class="max-w-4xl mx-auto animate-scale-in" style="opacity: 0;">
            <div class="relative pb-[56.25%] rounded-2xl overflow-hidden border border-white/5 shadow-2xl shadow-orange-500/5">
                <iframe class="absolute inset-0 w-full h-full"
                    src="https://www.youtube.com/embed/{{ $ovVideoId }}"
                    loading="lazy"
                    allowfullscreen
                    title="NasHub Overview">
                </iframe>
            </div>
        </div>
    </div>
</section>
@endif
@endif

{{-- Branding Marquee --}}
@php
// $brandingImages is now passed from HomeController
@endphp
@if(!empty($brandingImages) && count($brandingImages) >= 2)
<section class="py-8 sm:py-14 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/3 left-1/3 w-[500px] h-[500px] bg-orange-500/4 rounded-full blur-[120px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-amber-500/3 rounded-full blur-[100px] animate-float-delay"></div>
    </div>

    <div class="relative z-10">
        <div class="text-center mb-8 sm:mb-12 px-5 sm:px-6 lg:px-8 animate-slide-up" style="opacity: 0;">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">What We Offer</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight">Everything You Need to <span class="text-gradient">Stand Out</span></h2>
            <p class="text-base sm:text-xl text-gray-500 dark:text-white/40 mt-3 sm:mt-4 max-w-2xl mx-auto">Professional websites, portfolios, and digital presence — all in one place</p>
        </div>

        @php
        $repeatCount = max(2, ceil(8 / count($brandingImages)));
        $marqueeImages = collect();
        for ($i = 0; $i < $repeatCount; $i++) {
            $marqueeImages=$marqueeImages->concat($brandingImages);
            }
            $marqueeSet = $marqueeImages->toArray();
            @endphp
            <div>
                <div class="marquee-container overflow-hidden">
                    <div class="marquee-track flex w-max">
                        @foreach(array_merge($marqueeSet, $marqueeSet) as $image)
                        <div class="branding-card">
                            <img src="{{ asset($image['path']) }}" alt="{{ $image['alt'] ?? 'Branding' }}" loading="lazy">
                            <div class="branding-label">{{ $image['alt'] ?? 'Brand' }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="marquee-container overflow-hidden">
                    <div class="marquee-track-reverse flex w-max">
                        @php $reversed = array_reverse($marqueeSet); @endphp
                        @foreach(array_merge($reversed, $reversed) as $image)
                        <div class="branding-card">
                            <img src="{{ asset($image['path']) }}" alt="{{ $image['alt'] ?? 'Branding' }}" loading="lazy">
                            <div class="branding-label">{{ $image['alt'] ?? 'Brand' }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
    </div>
</section>
@endif

{{-- Problem Statement --}}
<section id="problem" data-reveal="pan-up" class="py-10 sm:py-20 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center mb-12 sm:mb-20" data-reveal="fade" data-reveal-delay="100">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">The Reality</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight">Your Resume Gets <span class="text-gradient">Ignored</span></h2>
            <p class="text-base sm:text-xl text-gray-500 dark:text-white/40 mt-3 sm:mt-4 max-w-2xl mx-auto">A portfolio gets you hired. Here is why you need one in 2026.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-5 sm:gap-8 max-w-5xl mx-auto">
            <div class="glass-strong rounded-3xl p-6 sm:p-8 border border-white/5 text-center" data-reveal="pop" data-reveal-delay="100">
                <div class="text-4xl sm:text-5xl font-bold text-gradient mb-2 sm:mb-3">87%</div>
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white mb-1 sm:mb-2">Recruiters Check Online</h3>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-white/40 leading-relaxed">Nearly 9 out of 10 hiring managers search for candidates online before making decisions. Without a portfolio, you are invisible.</p>
            </div>

            <div class="glass-strong rounded-3xl p-6 sm:p-8 border-orange-500/20 bg-orange-500/5 text-center" data-reveal="pop" data-reveal-delay="200">
                <div class="text-4xl sm:text-5xl font-bold text-gradient mb-2 sm:mb-3">3x</div>
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white mb-1 sm:mb-2">More Interview Invites</h3>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-white/40 leading-relaxed">Candidates with a professional portfolio receive three times more interview callbacks than those with just a resume.</p>
            </div>

            <div class="glass-strong rounded-3xl p-6 sm:p-8 border border-white/5 text-center" data-reveal="pop" data-reveal-delay="300">
                <div class="text-4xl sm:text-5xl font-bold text-gradient mb-2 sm:mb-3">24/7</div>
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white mb-1 sm:mb-2">Always Working For You</h3>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-white/40 leading-relaxed">Your portfolio reaches clients and employers worldwide while you sleep. It is your always-on ambassador.</p>
            </div>
        </div>

        <div class="text-center mt-10 sm:mt-16" data-reveal="fade" data-reveal-delay="400">
            <a href="{{ route('how-it-works') }}" class="btn-secondary inline-flex items-center gap-2">
                See How It Works
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- How It Works (Brief) --}}
<section id="how-it-works" data-reveal="pan-up" class="py-10 sm:py-20 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center mb-12 sm:mb-20" data-reveal="fade" data-reveal-delay="100">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">How It Works</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight">{{ $c['how_it_works_title'] ?? 'Simple three-step process' }}</h2>
            <p class="text-base sm:text-xl text-gray-500 dark:text-white/40 mt-3 sm:mt-4 max-w-2xl mx-auto">{{ $c['how_it_works_subtitle'] ?? 'We do the heavy lifting — you get the results' }}</p>
        </div>

        <div class="grid md:grid-cols-3 gap-5 sm:gap-8">
            <div class="glass-strong rounded-3xl p-6 sm:p-8 border border-white/5 hover:border-orange-500/20 transition-all duration-300" data-reveal="pan-up" data-reveal-delay="150">
                <div class="absolute -top-3 sm:-top-4 -left-3 sm:-left-4 w-10 h-10 sm:w-12 sm:h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-base sm:text-lg shadow-lg shadow-orange-500/20">1</div>
                <div class="icon-box icon-box-orange mb-4 sm:mb-6 mt-3 sm:mt-4">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-semibold mb-2 sm:mb-3">Fill In Your Details</h3>
                <p class="text-sm sm:text-base text-gray-500 dark:text-white/40 leading-relaxed">Complete our simple form with your information, experience, skills, and photos. Takes about 15 minutes.</p>
            </div>

            <div class="glass-strong rounded-3xl p-6 sm:p-8 border-orange-500/20 bg-orange-500/5 relative" data-reveal="pan-up" data-reveal-delay="250">
                <div class="absolute -top-3 sm:-top-4 -left-3 sm:-left-4 w-10 h-10 sm:w-12 sm:h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-base sm:text-lg shadow-lg shadow-orange-500/20">2</div>
                <div class="icon-box icon-box-orange mb-4 sm:mb-6 mt-3 sm:mt-4">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-semibold mb-2 sm:mb-3">We Build It</h3>
                <p class="text-sm sm:text-base text-gray-500 dark:text-white/40 leading-relaxed">Our team hand-crafts your portfolio with a professional, modern design optimized for all devices.</p>
            </div>

            <div class="glass-strong rounded-3xl p-6 sm:p-8 border border-white/5 hover:border-orange-500/20 transition-all duration-300" data-reveal="pan-up" data-reveal-delay="350">
                <div class="absolute -top-3 sm:-top-4 -left-3 sm:-left-4 w-10 h-10 sm:w-12 sm:h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-white font-bold text-base sm:text-lg shadow-lg shadow-orange-500/20">3</div>
                <div class="icon-box icon-box-orange mb-4 sm:mb-6 mt-3 sm:mt-4">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-semibold mb-2 sm:mb-3">Go Live</h3>
                <p class="text-sm sm:text-base text-gray-500 dark:text-white/40 leading-relaxed">Receive your unique portfolio link within 2-3 working days. Share it with employers and clients.</p>
            </div>
        </div>

        <div class="text-center mt-10 sm:mt-16" data-reveal="fade" data-reveal-delay="450">
            <a href="{{ route('how-it-works') }}" class="btn-secondary inline-flex items-center gap-2">
                Learn More About the Process
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- Pricing Preview --}}
<section id="pricing" data-reveal="pan-up" class="py-10 sm:py-20 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center mb-12 sm:mb-20" data-reveal="fade" data-reveal-delay="100">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Pricing</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight">Simple, <span class="text-gradient">Transparent</span> Pricing</h2>
            <p class="text-base sm:text-xl text-gray-500 dark:text-white/40 max-w-2xl mx-auto">Choose the plan that fits your needs. No hidden fees, cancel anytime.</p>
        </div>

        @if(!empty($pricingBanners))
        <div class="max-w-5xl mx-auto mb-10 sm:mb-12 relative overflow-hidden rounded-2xl sm:rounded-3xl glass-strong border border-white/5" x-data="{
            current: 0,
            images: {{ json_encode($pricingBanners) }},
            interval: null,
            start() {
                this.interval = setInterval(() => { this.next(); }, 5000);
            },
            stop() {
                clearInterval(this.interval);
            },
            next() {
                this.current = (this.current + 1) % this.images.length;
            },
            prev() {
                this.current = (this.current - 1 + this.images.length) % this.images.length;
            },
            go(i) { this.current = i; }
        }" x-init="start()" @mouseenter="stop()" @mouseleave="start()" data-reveal="fade" data-reveal-delay="100">
            <div class="relative aspect-[2/1] sm:aspect-[21/9] overflow-hidden">
                <template x-for="(image, i) in images" :key="i">
                    <div x-show="current === i" x-transition:enter="transition-all duration-700 ease-in-out" x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition-all duration-700 ease-in-out" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute inset-0">
                        <img :src="image.path" :alt="image.alt" class="w-full h-full object-cover">
                    </div>
                </template>
            </div>
            <button @click="prev()" class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center transition-all duration-300 backdrop-blur-sm border border-white/10">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button @click="next()" class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center transition-all duration-300 backdrop-blur-sm border border-white/10">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-2">
                <template x-for="(image, i) in images" :key="i">
                    <button @click="go(i)" :class="current === i ? 'w-6 bg-orange-500' : 'w-2 bg-white/40 hover:bg-white/60'" class="h-2 rounded-full transition-all duration-300"></button>
                </template>
            </div>
        </div>
        @endif

        <div class="max-w-4xl mx-auto mb-10 sm:mb-16" x-data="{ activePlan: 'subdomain' }">
            <div class="flex justify-center mb-10">
                <div class="inline-flex bg-white/5 border border-white/10 p-1.5 rounded-full relative w-full max-w-sm sm:max-w-2xl">
                    <button @click="activePlan = 'subdomain'" 
                        :class="activePlan === 'subdomain' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-400 dark:text-white/60 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5'" 
                        class="flex-1 relative px-4 sm:px-8 py-2.5 sm:py-3 text-sm sm:text-base font-bold rounded-full transition-all duration-300 text-center">
                        NasHub Subdomain
                    </button>
                    <button @click="activePlan = 'custom'" 
                        :class="activePlan === 'custom' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-400 dark:text-white/60 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5'" 
                        class="flex-1 relative px-4 sm:px-8 py-2.5 sm:py-3 text-sm sm:text-base font-bold rounded-full transition-all duration-300 text-center">
                        Custom Domain
                    </button>
                    <button @click="activePlan = 'website'" 
                        :class="activePlan === 'website' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-400 dark:text-white/60 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5'" 
                        class="flex-1 relative px-4 sm:px-8 py-2.5 sm:py-3 text-sm sm:text-base font-bold rounded-full transition-all duration-300 text-center">
                        Custom Website
                    </button>
                </div>
            </div>
            {{-- Hero: NasHub Subdomain --}}
            <div x-show="activePlan === 'subdomain'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="glass-strong rounded-3xl overflow-hidden border-2 border-orange-500/30 bg-orange-500/5 relative mb-5 sm:mb-8" data-reveal="pan-up" data-reveal-delay="150">
                <div class="absolute top-0 right-0 px-4 sm:px-6 py-1.5 sm:py-2 bg-gradient-to-r from-orange-500 to-amber-500 text-white text-xs sm:text-sm font-bold rounded-bl-2xl shadow-lg shadow-orange-500/20">BEST VALUE</div>
                <div class="p-6 sm:p-10">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 bg-orange-500/15 border border-orange-500/20 text-sm text-orange-400 rounded-full mb-4">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                </svg>
                                NasHub Subdomain
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-bold mb-2">Get started with NasHub</h2>
                            <p class="text-gray-500 dark:text-white/40">Your portfolio live on a professional NasHub link</p>
                        </div>
                        <div class="text-left sm:text-right flex-shrink-0">
                            <div class="text-xs text-gray-500 dark:text-white/40 mb-1">Setup</div>
                            <div class="text-3xl sm:text-4xl font-bold text-gray-800 dark:text-white">£10</div>
                            <div class="text-xs text-gray-500 dark:text-white/30 mt-2">then <strong class="text-green-400">£12/yr</strong> (just £1/mo)</div>
                        </div>
                    </div>

                    <div class="mb-8 p-5 glass rounded-2xl border border-orange-500/10">
                        <p class="text-center text-sm text-gray-500 dark:text-white/40 mb-2">Your portfolio URL</p>
                        <p class="text-center text-xl sm:text-2xl font-mono text-orange-400 font-bold tracking-wide">yourname.nashub.uk</p>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-6 mb-8">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-white/80 uppercase tracking-wider mb-3 flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-orange-500/20 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </span>
                                Setup Includes
                            </h3>
                            <ul class="space-y-2.5">
                                @foreach(['Professional portfolio creation', 'Personalised design', 'Portfolio setup and publishing', 'Live at yourname.nashub.uk', '3 months free hosting & maintenance'] as $item)
                                <li class="flex items-center gap-3 text-sm text-gray-600 dark:text-white/60">
                                    <svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    {{ $item }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-white/80 uppercase tracking-wider mb-3 flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-green-500/20 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </span>
                                Maintenance Includes
                            </h3>
                            <ul class="space-y-2.5">
                                @foreach(['Portfolio hosting & security', 'Portfolio kept live online', '1 free update every month', 'Additional updates: £5 each', 'Cancel anytime'] as $item)
                                <li class="flex items-center gap-3 text-sm text-gray-600 dark:text-white/60">
                                    <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    {{ $item }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <a href="{{ route('register', ['plan' => 'subdomain']) }}" class="group relative w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-orange-500 to-amber-500 text-white font-semibold rounded-2xl overflow-hidden transition-all duration-300 hover:shadow-[0_8px_32px_rgba(212,74,38,0.35)] active:scale-[0.98] text-base sm:text-lg">
                            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-orange-400 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                            <span class="relative">Get Your NasHub Subdomain</span>
                            <svg class="relative w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <p class="text-xs text-gray-500 dark:text-white/30">One-time payment — includes <strong>3 months free</strong></p>
                    </div>
                </div>
            </div>

            {{-- Upgrade: Custom Domain --}}
            <div x-show="activePlan === 'custom'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="glass-strong rounded-2xl overflow-hidden border border-white/5 hover:border-orange-500/20 transition-all duration-300 hover:shadow-lg hover:shadow-orange-500/5" style="display: none;" x-cloak>
                <div class="p-6 sm:p-8">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-gradient-to-br from-orange-500/15 to-orange-500/5 border border-orange-500/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg sm:text-xl font-bold">Custom Domain</h3>
                            <p class="text-sm sm:text-base text-gray-500 dark:text-white/40">Upgrade to your own domain — <span class="font-mono text-orange-400 font-medium">yourname.com</span></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-6">
                        <div class="text-center p-4 sm:p-5 glass rounded-xl border border-orange-500/10">
                            <p class="text-[0.6rem] uppercase tracking-widest text-gray-400 dark:text-white/30 font-semibold mb-1.5">Setup Fee</p>
                            <p class="text-2xl sm:text-3xl font-bold text-white">£12</p>
                            <p class="text-[0.65rem] text-gray-400 dark:text-white/30 mt-1">one-time payment</p>
                        </div>
                        <div class="text-center p-4 sm:p-5 glass rounded-xl border border-green-500/10">
                            <p class="text-[0.6rem] uppercase tracking-widest text-gray-400 dark:text-white/30 font-semibold mb-1.5">Maintenance</p>
                            <p class="text-2xl sm:text-3xl font-bold text-green-400">£5<span class="text-sm sm:text-base font-medium text-white/40">/mo</span></p>
                            <p class="text-[0.65rem] text-green-400/70 mt-1">or <span class="font-semibold">£50/yr</span> <span class="line-through text-white/20">£60</span> — save 17%</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mb-6 px-3.5 py-3 glass rounded-xl border border-white/5">
                        <span class="text-xs sm:text-sm text-gray-500 dark:text-white/40">Includes <span class="text-green-400 font-semibold">3 months free</span> hosting</span>
                        <span class="hidden sm:inline text-white/10">|</span>
                        <span class="text-xs sm:text-sm text-gray-500 dark:text-white/40">Cancel anytime</span>
                    </div>

                    <ul class="space-y-2.5 mb-6">
                        @foreach(['Domain connection & setup', 'Professional portfolio creation', 'Personalised design', '3 months free hosting & maintenance', '1 free update every month'] as $item)
                        <li class="flex items-center gap-3 text-sm text-gray-600 dark:text-white/60">
                            <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path d="M5 13l4 4L19 7" />
                            </svg>
                            {{ $item }}
                        </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('register', ['plan' => 'custom_domain']) }}" class="group relative w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 sm:py-4 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold text-base sm:text-lg rounded-xl transition-all duration-300 shadow-lg shadow-orange-500/20 hover:shadow-orange-500/30 active:scale-[0.98]">
                        <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-orange-400 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-xl"></span>
                        <span class="relative">Get Started — £12</span>
                        <svg class="relative w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Custom Website Request --}}
            <div x-show="activePlan === 'website'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="glass-strong rounded-3xl overflow-hidden border border-white/5 relative" style="display: none;" x-cloak>
                <div class="p-6 sm:p-8">
                    <div class="mb-6">
                        <div class="flex items-center gap-2.5 mb-3">
                            <div class="w-8 h-8 rounded-lg bg-orange-500/15 border border-orange-500/20 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            </div>
                            <span class="text-xs font-semibold text-orange-400 uppercase tracking-widest">Fully Custom</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold mb-1.5">Custom Website</h2>
                        <p class="text-sm text-gray-500 dark:text-white/40">Need something beyond a portfolio? Tell us what you want and we will build it.</p>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 p-4 glass rounded-xl bg-green-500/10 border-green-500/20 text-green-600 dark:text-green-400 text-sm flex items-center gap-2">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('website-request.store') }}" method="POST" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="ws-home-name" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Your Name *</label>
                                <input type="text" name="name" id="ws-home-name" required value="{{ old('name') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="John Smith">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="ws-home-email" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Email Address *</label>
                                <input type="email" name="email" id="ws-home-email" required value="{{ old('email') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="you@email.com">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="ws-home-whatsapp" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">WhatsApp Number</label>
                                <input type="text" name="whatsapp" id="ws-home-whatsapp" value="{{ old('whatsapp') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="+44 7XXX XXX XXX">
                                @error('whatsapp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="ws-home-telegram" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Telegram Handle</label>
                                <input type="text" name="telegram" id="ws-home-telegram" value="{{ old('telegram') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="@username">
                                @error('telegram') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        @error('contact') <p class="text-red-500 text-xs -mt-3">{{ $message }}</p> @enderror
                        <p class="text-xs text-gray-400 dark:text-white/30 -mt-3">Please provide at least a WhatsApp or Telegram contact.</p>

                        <div>
                            <label for="ws-home-type" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">What kind of website do you need? *</label>
                            <select name="website_type" id="ws-home-type" required class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500">
                                <option value="">Select a type...</option>
                                <option value="business" {{ old('website_type') === 'business' ? 'selected' : '' }}>Business Website</option>
                                <option value="ecommerce" {{ old('website_type') === 'ecommerce' ? 'selected' : '' }}>E-Commerce / Online Store</option>
                                <option value="portfolio" {{ old('website_type') === 'portfolio' ? 'selected' : '' }}>Portfolio</option>
                                <option value="blog" {{ old('website_type') === 'blog' ? 'selected' : '' }}>Blog</option>
                                <option value="landing_page" {{ old('website_type') === 'landing_page' ? 'selected' : '' }}>Landing Page</option>
                                <option value="other" {{ old('website_type') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('website_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="ws-home-description" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Tell us about your website *</label>
                            <textarea name="description" id="ws-home-description" rows="5" required class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Describe what you need — pages, features, style, anything that helps us understand your vision...">{{ old('description') }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary w-full text-lg flex items-center justify-center gap-2">
                            <span x-show="!submitting" class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                Submit Request
                            </span>
                            <span x-show="submitting" class="inline-flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                Submitting...
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @if(isset($addons) && $addons->isNotEmpty())
        <div class="max-w-5xl mx-auto mb-10 sm:mb-16">
            <div class="relative flex items-center gap-4 mb-10">
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-orange-500/20 to-transparent"></div>
                <span class="text-sm font-semibold text-orange-400 uppercase tracking-widest whitespace-nowrap">Optional Add-ons</span>
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-orange-500/20 to-transparent"></div>
            </div>

            @php $addonArray = $addons->toArray() @endphp
            <div class="marquee-container overflow-hidden">
                <div class="addon-marquee-track">
                    @foreach(array_merge($addonArray, $addonArray) as $addon)
                    @php
                    $isFree = ($addon['effective_price'] ?? $addon['price']) === 0;
                    $hasOffer = ($addon['has_active_offer'] ?? false) && ($addon['offer_price'] ?? null);
                    @endphp
                    <div class="addon-card-wrapper" x-data="{ open: false }">
                        <div class="addon-card" @click="open = !open" :class="{ 'is-active': open }" role="button" :aria-expanded="open" tabindex="0" @keydown.enter.prevent="open = !open" @keydown.space.prevent="open = !open">
                            @if($addon['image'])
                            <img src="{{ asset('storage/' . $addon['image']) }}" alt="{{ $addon['name'] }}" loading="lazy">
                            @else
                            <div class="addon-card-placeholder">
                                <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            @endif
                            <div class="addon-card-hint">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        <div class="addon-details" x-show="open" x-collapse.duration.300ms @click.outside="open = false">
                            <h4 class="addon-details-title">{{ $addon['name'] }}</h4>
                            @if($addon['description'] ?? null)
                            <p class="addon-details-desc">{{ $addon['description'] }}</p>
                            @endif
                            <div class="addon-details-footer">
                                <span class="addon-details-price">
                                    @if($isFree)
                                    Free
                                    @elseif($hasOffer)
                                    <span class="addon-price-old">{{ $addon['formatted_price'] ?? '' }}</span>
                                    <span>{{ $addon['formatted_offer_price'] ?? '' }}</span>
                                    @else
                                    <span>{{ $addon['formatted_price'] ?? '' }}</span>
                                    @endif
                                </span>
                                @if($hasOffer)
                                <span class="addon-badge-offer">Offer</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <p class="text-center text-sm text-gray-500 dark:text-white/40 mt-8 sm:max-w-2xl mx-auto">
                Available as optional add-ons during package purchase or after your package is activated.
            </p>
        </div>
        @endif

        <div class="text-center" data-reveal="fade" data-reveal-delay="400">
            <a href="{{ route('pricing') }}" class="btn-secondary inline-flex items-center gap-2 no-underline">
                View Full Pricing Details
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- Featured Showcase --}}
@if(isset($featuredProfiles) && $featuredProfiles->count() > 0)
<section data-reveal="pan-up" class="py-10 sm:py-20 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center mb-10 sm:mb-16" data-reveal="fade" data-reveal-delay="100">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Real Results</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight">Handcrafted <span class="text-gradient">Portfolios</span></h2>
            <p class="text-base sm:text-xl text-gray-500 dark:text-white/40 mt-3 sm:mt-4 max-w-2xl mx-auto">Each portfolio is custom-built by our team — no templates, no automation, just quality.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            @foreach($featuredProfiles as $i => $p)
            <a href="{{ $p->portfolio_url ?: route('portfolio.show', $p->slug) }}" {{ $p->portfolio_url ? 'target=_blank rel=noopener noreferrer' : '' }} class="glass-strong rounded-3xl overflow-hidden border border-white/5 hover:border-orange-500/20 transition-all duration-300 group block" data-reveal="scale" data-reveal-delay="{{ 100 + ($i % 6) * 100 }}">
                @if($p->showcase_image)
                <img src="{{ asset('storage/' . $p->showcase_image) }}" alt="{{ $p->full_name }}" loading="lazy" class="w-full h-44 sm:h-52 object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-44 sm:h-52 bg-gradient-to-br from-orange-500/20 to-amber-500/20 flex items-center justify-center">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl bg-orange-500 flex items-center justify-center text-xl sm:text-2xl font-bold text-white shadow-lg">
                        {{ substr($p->full_name, 0, 1) }}
                    </div>
                </div>
                @endif
                <div class="p-5 sm:p-6">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white group-hover:text-orange-400 transition-colors">{{ $p->full_name }}</h3>
                    @if($p->profession)
                    <p class="text-orange-400/70 text-xs sm:text-sm mt-0.5">{{ $p->profession }}</p>
                    @endif
                    @if($p->bio)
                    <p class="text-xs sm:text-sm text-gray-500 dark:text-white/40 mt-2 sm:mt-3 leading-relaxed line-clamp-2">{{ Str::limit($p->bio, 100) }}</p>
                    @endif
                    <div class="mt-3 sm:mt-4 flex items-center text-orange-400 text-xs sm:text-sm font-medium group-hover:translate-x-1 transition-transform duration-300">
                        View Portfolio
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="text-center mt-8 sm:mt-12" data-reveal="fade" data-reveal-delay="600">
            <a href="{{ route('showcase') }}" class="btn-secondary inline-flex items-center gap-2">
                View All Portfolios
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- Resume CTA --}}
<section id="resume" data-reveal="pan-up" class="py-10 sm:py-20 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/3 left-1/4 w-[600px] h-[600px] bg-gradient-to-br from-orange-500/10 to-amber-500/5 rounded-full blur-[160px] animate-pulse-glow"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-500/5 rounded-full blur-[120px] animate-drift"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-orange-500/5 via-transparent to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 items-center">
            {{-- Image side --}}
            <div data-reveal="pan-left" data-reveal-delay="100" class="relative">
                <div class="relative">
                    <img src="{{ asset('images/resume-free-badge.svg') }}" alt="Free Resume Builder"
                        class="w-full max-w-xs sm:max-w-md mx-auto lg:max-w-full drop-shadow-2xl">
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-orange-500/10 rounded-full blur-[60px] animate-pulse-glow"></div>
                    <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-amber-500/10 rounded-full blur-[60px] animate-drift-reverse"></div>
                </div>

                {{-- Floating stat cards --}}
                <div class="absolute top-4 -left-4 glass-strong rounded-2xl px-4 py-3 border border-white/10 shadow-xl animate-float hidden lg:block">
                    <p class="text-2xl font-bold text-orange-400">100%</p>
                    <p class="text-xs text-gray-500 dark:text-white/50">Free to use</p>
                </div>
                <div class="absolute bottom-12 -right-4 glass-strong rounded-2xl px-4 py-3 border border-white/10 shadow-xl animate-float-delay hidden lg:block">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">No card needed</p>
                    </div>
                </div>
            </div>

            {{-- Content side --}}
            <div data-reveal="pan-right" data-reveal-delay="200">
                <div class="glass-strong rounded-3xl p-6 sm:p-10 lg:p-14 border border-orange-500/10 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/5 rounded-full blur-[80px] -translate-y-1/2 translate-x-1/2"></div>
                    <div class="relative">
                        <div class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold uppercase tracking-widest text-white bg-gradient-to-r from-orange-500 to-amber-500 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full mb-4 sm:mb-6 shadow-lg shadow-orange-500/20 animate-bounce-subtle">
                            <span class="relative flex h-2 w-2 sm:h-2.5 sm:w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 sm:h-2.5 sm:w-2.5 bg-white"></span>
                            </span>
                            Free — No Credit Card Required
                        </div>
                        <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold text-gray-800 dark:text-white leading-tight">
                            Build Your Professional<br class="hidden sm:block">
                            <span class="text-gradient">Resume for Free</span>
                        </h2>
                        <p class="text-sm sm:text-lg text-gray-500 dark:text-white/50 mt-3 sm:mt-5 max-w-xl leading-relaxed">
                            Create a stunning portfolio and resume in minutes. Fill in your details, pick a template,
                            and get a shareable portfolio link plus a <strong class="text-orange-400">free PDF download</strong>.
                        </p>
                        <div class="flex flex-wrap gap-2 sm:gap-3 mt-4 sm:mt-6 mb-6 sm:mb-10">
                            <span class="inline-flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm text-gray-600 dark:text-white/50 bg-green-500/10 px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl border border-green-500/10">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                PDF Resume
                            </span>
                            <span class="inline-flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm text-gray-600 dark:text-white/50 bg-orange-500/10 px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl border border-orange-500/10">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Portfolio Website
                            </span>
                            <span class="inline-flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm text-gray-600 dark:text-white/50 bg-blue-500/10 px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl border border-blue-500/10">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                No Design Skills
                            </span>
                        </div>
                        <a href="{{ route('user.profile.create') }}" class="btn-primary inline-flex items-center justify-center sm:inline-flex gap-2 text-sm sm:text-base px-6 sm:px-8 py-3 sm:py-4 group w-full sm:w-auto">
                            Start Building Now
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                        @guest
                        <p class="text-xs sm:text-sm text-gray-400 dark:text-white/30 mt-3 sm:mt-4 text-center sm:text-left">Already have an account? <a href="{{ route('login') }}" class="text-orange-400 hover:underline">Sign in</a></p>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Testimonials Marquee --}}
@if(isset($testimonials) && $testimonials->count() > 0)
<section id="testimonials" data-reveal="pan-up" class="py-10 sm:py-20 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
    </div>

    <div class="relative z-10">
        <div class="text-center mb-10 sm:mb-16 px-5 sm:px-6 lg:px-8" data-reveal="fade" data-reveal-delay="100">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Testimonials</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight">What our clients say</h2>
            <p class="text-base sm:text-xl text-gray-500 dark:text-white/40 mt-3 sm:mt-4 max-w-2xl mx-auto">Real feedback from real clients</p>
        </div>

        <div class="marquee-container overflow-hidden py-4">
            <div class="marquee-track flex gap-5 w-max">
                @foreach($testimonials as $testimonial)
                <div class="group block w-80 flex-shrink-0">
                    <div class="glass-strong rounded-3xl p-6 border border-white/5 h-full">
                        <div class="flex items-center gap-1 mb-4">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                @endfor
                        </div>
                        <p class="text-sm text-gray-600 dark:text-white/60 leading-relaxed mb-5 italic">"{{ $testimonial->content }}"</p>
                        <div class="flex items-center gap-3 pt-4 border-t border-white/5">
                            <div class="w-9 h-9 bg-orange-500 rounded-lg flex items-center justify-center text-white font-bold text-sm">
                                {{ substr($testimonial->author_name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ $testimonial->author_name }}</p>
                                <p class="text-xs text-gray-400 dark:text-white/30">Verified Client</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @foreach($testimonials as $testimonial)
                <div class="group block w-80 flex-shrink-0">
                    <div class="glass-strong rounded-3xl p-6 border border-white/5 h-full">
                        <div class="flex items-center gap-1 mb-4">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                @endfor
                        </div>
                        <p class="text-sm text-gray-600 dark:text-white/60 leading-relaxed mb-5 italic">"{{ $testimonial->content }}"</p>
                        <div class="flex items-center gap-3 pt-4 border-t border-white/5">
                            <div class="w-9 h-9 bg-orange-500 rounded-lg flex items-center justify-center text-white font-bold text-sm">
                                {{ substr($testimonial->author_name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ $testimonial->author_name }}</p>
                                <p class="text-xs text-gray-400 dark:text-white/30">Verified Client</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- Blog Section --}}
@if(isset($blogPosts) && $blogPosts->count() > 0)
<section class="py-10 sm:py-20 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center mb-10 sm:mb-16 animate-slide-up" style="opacity: 0;">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Latest Insights</p>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight">Tips & Guides from <span class="text-gradient">Our Blog</span></h2>
            <p class="text-base sm:text-xl text-gray-500 dark:text-white/40 mt-3 sm:mt-4 max-w-2xl mx-auto">Learn how to build a standout professional presence</p>
        </div>

        <div class="grid md:grid-cols-2 gap-4 sm:gap-5 max-w-5xl mx-auto">
            @foreach($blogPosts as $i => $post)
            <a href="{{ route('blog.show', $post->slug) }}" class="group animate-slide-up" style="opacity: 0; animation-delay: {{ ($i % 4) * 0.08 }}s">
                <div class="flex gap-0 glass-strong rounded-2xl overflow-hidden border border-white/5 group-hover:border-orange-500/20 transition-all duration-500 h-full">
                    <div class="w-28 sm:w-36 flex-shrink-0 relative overflow-hidden">
                        @if($post->featured_image)
                        <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @else
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-500/20 to-amber-500/20 flex items-center justify-center">
                            <svg class="w-8 h-8 text-orange-400/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-r from-black/20 via-transparent to-transparent"></div>
                    </div>
                    <div class="flex-1 min-w-0 p-3 sm:p-4 flex flex-col justify-center">
                        @if($post->category)
                        <span class="self-start inline-block px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-orange-400 bg-orange-500/10 rounded-md mb-1.5">{{ $post->category->name }}</span>
                        @endif
                        <h3 class="text-xs sm:text-sm font-semibold text-gray-900 dark:text-white leading-snug group-hover:text-orange-400 transition-colors duration-300 line-clamp-2">{{ $post->title }}</h3>
                        <p class="text-[11px] sm:text-xs text-gray-500 dark:text-white/50 mt-1 leading-relaxed line-clamp-2">{{ Str::limit(strip_tags($post->excerpt ?? $post->content ?? ''), 100) }}</p>
                        <div class="flex items-center gap-2 mt-2 pt-2 border-t border-white/5">
                            <div class="w-5 h-5 bg-orange-500 rounded flex items-center justify-center text-white font-bold text-[8px] flex-shrink-0">
                                {{ substr($post->author->name, 0, 1) }}
                            </div>
                            <span class="text-[10px] text-gray-400 dark:text-white/30 truncate">{{ $post->author->name }}</span>
                            <span class="text-[10px] text-gray-400 dark:text-white/20">&middot;</span>
                            <span class="text-[10px] text-gray-400 dark:text-white/30">{{ $post->published_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="text-center mt-10 sm:mt-16 animate-slide-up" style="opacity: 0;">
            <a href="{{ route('blog.index') }}" class="btn-primary inline-flex items-center gap-2 px-6 sm:px-8 py-2.5 sm:py-3">
                View All Articles
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- Nas Digital Studio Promotion --}}
<section class="py-10 sm:py-16 relative overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-orange-500/20 to-transparent"></div>
    <div class="relative z-10 max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-[0.95fr_1.05fr] gap-8 lg:gap-12 items-stretch">
            <div class="animate-slide-in-left flex flex-col justify-center" style="opacity: 0;">
                <span class="text-orange-400 text-xs sm:text-sm font-semibold uppercase tracking-widest">Beyond Portfolios</span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight text-gray-900 dark:text-white mt-3 mb-5">
                    Professional digital services for growing brands.
                </h2>
                <p class="text-base sm:text-lg text-gray-600 dark:text-white/50 leading-relaxed max-w-xl">
                    Nas Digital Studio supports founders, creators, and businesses with production-ready creative, web, and marketing work. Clear scope, polished delivery, and a team that understands commercial outcomes.
                </p>

                <div class="grid grid-cols-3 gap-3 sm:gap-4 mt-8 max-w-xl">
                    <div class="border-l border-orange-500/40 pl-3 sm:pl-4">
                        <p class="text-lg sm:text-2xl font-bold text-gray-900 dark:text-white">UK</p>
                        <p class="text-[11px] sm:text-xs text-gray-500 dark:text-white/40 mt-1">Based team</p>
                    </div>
                    <div class="border-l border-orange-500/40 pl-3 sm:pl-4">
                        <p class="text-lg sm:text-2xl font-bold text-gray-900 dark:text-white">Global</p>
                        <p class="text-[11px] sm:text-xs text-gray-500 dark:text-white/40 mt-1">Client support</p>
                    </div>
                    <div class="border-l border-orange-500/40 pl-3 sm:pl-4">
                        <p class="text-lg sm:text-2xl font-bold text-gray-900 dark:text-white">4</p>
                        <p class="text-[11px] sm:text-xs text-gray-500 dark:text-white/40 mt-1">Core services</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a href="https://studio.nasdigital.uk/" target="_blank" rel="noopener noreferrer" class="btn-primary inline-flex items-center justify-center gap-2 px-6 py-3 text-sm group">
                        Visit Nas Digital Studio
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                    <a href="{{ route('contact') }}" class="btn-secondary inline-flex items-center justify-center px-6 py-3 text-sm">
                        Discuss a Project
                    </a>
                </div>
            </div>

            <div class="animate-slide-in-right" style="opacity: 0;">
                <div class="glass-strong border border-white/10 rounded-3xl p-5 sm:p-6 lg:p-7 h-full">
                    <div class="flex items-start justify-between gap-4 pb-5 border-b border-gray-200/70 dark:border-white/10">
                        <div>
                            <p class="text-xs uppercase tracking-widest text-orange-400 font-semibold">Nas Digital Studio</p>
                            <h3 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white mt-2">Creative and technical delivery</h3>
                        </div>
                        <div class="hidden sm:flex w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/20 items-center justify-center text-orange-400 font-bold">N</div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3 mt-5">
                        <div class="rounded-2xl border border-gray-200/70 dark:border-white/10 bg-white/70 dark:bg-white/[0.03] p-4">
                            <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white">Video Production</h4>
                            <p class="text-xs text-gray-500 dark:text-white/40 leading-relaxed mt-2">Editing, branded content, reels, and campaign-ready video assets.</p>
                        </div>
                        <div class="rounded-2xl border border-gray-200/70 dark:border-white/10 bg-white/70 dark:bg-white/[0.03] p-4">
                            <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white">Image Retouching</h4>
                            <p class="text-xs text-gray-500 dark:text-white/40 leading-relaxed mt-2">Professional cleanup, product visuals, portraits, and brand imagery.</p>
                        </div>
                        <div class="rounded-2xl border border-gray-200/70 dark:border-white/10 bg-white/70 dark:bg-white/[0.03] p-4">
                            <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white">Web Development</h4>
                            <p class="text-xs text-gray-500 dark:text-white/40 leading-relaxed mt-2">Landing pages, business websites, custom builds, and integrations.</p>
                        </div>
                        <div class="rounded-2xl border border-gray-200/70 dark:border-white/10 bg-white/70 dark:bg-white/[0.03] p-4">
                            <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                                </svg>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white">Digital Marketing</h4>
                            <p class="text-xs text-gray-500 dark:text-white/40 leading-relaxed mt-2">Content planning, campaign assets, growth support, and analytics.</p>
                        </div>
                    </div>

                    <div class="mt-5 rounded-2xl bg-gray-950 text-white p-4 sm:p-5 border border-white/10">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="text-xs text-orange-300 uppercase tracking-widest font-semibold">Delivery Standard</p>
                                <p class="text-sm sm:text-base font-semibold mt-1">Professional briefs, transparent timelines, polished handover.</p>
                            </div>
                            <span class="inline-flex w-fit items-center rounded-full bg-green-400/10 px-3 py-1 text-xs font-medium text-green-300 border border-green-400/20">Available worldwide</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- Final CTA --}}
<section id="cta" data-reveal="pan-up" class="py-10 sm:py-20 relative overflow-hidden">

    <div class="relative z-10 max-w-3xl mx-auto px-5 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight text-gray-800 dark:text-white mb-3 sm:mb-4" data-reveal="fade" data-reveal-delay="100">{{ $c['cta_title'] ?? 'Let us build your portfolio — while you focus on your career' }}</h2>
        <p class="text-sm sm:text-lg text-gray-500 dark:text-white/40 mb-6 sm:mb-10 max-w-md mx-auto" data-reveal="fade" data-reveal-delay="200">{{ $c['cta_description'] ?? 'No templates, no DIY builders. Just fill in a form and get a professional portfolio delivered in days.' }}</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center" data-reveal="fade" data-reveal-delay="300">
            <a href="{{ route('register') }}" class="btn-primary px-8 sm:px-10 py-3 sm:py-3.5 w-full sm:w-auto">{{ $c['cta_button'] ?? 'Start Your Portfolio' }}</a>
            <a href="{{ route('how-it-works') }}" class="btn-secondary px-8 sm:px-10 py-3 sm:py-3.5 w-full sm:w-auto">See How It Works</a>
        </div>
    </div>
</section>
@endsection

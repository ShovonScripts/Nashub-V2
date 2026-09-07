@extends('layouts.user')

@section('page_title', 'Business Card')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
@endpush

@section('content')
@php
    $shortName = $fullName;
    if (mb_strlen($fullName) > 20) {
        $parts = explode(' ', $fullName);
        $shortName = $parts[0] . ' ' . end($parts);
    }
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Business Card</h1>
            <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Generate a stylish business card with your name and QR code</p>
        </div>
    </div>

    {{-- Business Card Guide --}}
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <x-user.guide title="Guide" id="business-card">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-user.guide-panel title="Your Digital Business Card" color="blue">
                    Generate a stylish business card with your name, profession, and a QR code that links to your portfolio. Share it digitally or print it for networking events.
                </x-user.guide-panel>
                <x-user.guide-panel title="How to Use" color="green">
                    <strong>1.</strong> Preview your card below<br>
                    <strong>2.</strong> Click "Download as PNG" to save<br>
                    <strong>3.</strong> Share via email or messaging apps<br>
                    <strong>4.</strong> Print for in-person networking<br>
                    The QR code links directly to your live portfolio.
                </x-user.guide-panel>
            </div>
            <x-user.guide-panel title="Tips" color="gray">
                • Your portfolio must be live before you can generate a card<br>
                • The card updates automatically when your profile changes<br>
                • Print on quality cardstock for a professional feel<br>
                • Share digitally on LinkedIn or email signatures
            </x-user.guide-panel>
        </x-user.guide>
    </div>

    @if(!$portfolioUrl)
        <div class="rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 p-6 text-center">
            <p class="text-amber-700 dark:text-amber-300 font-medium">No portfolio found</p>
            <p class="text-amber-600 dark:text-amber-400 text-sm mt-1">Create your portfolio first to generate a business card.</p>
            <a href="{{ route('user.packages.choose') }}" class="inline-block mt-4 px-5 py-2.5 bg-orange-500 text-white rounded-xl hover:bg-orange-600 transition text-sm font-medium">Create Portfolio</a>
        </div>
    @else
        <div class="grid lg:grid-cols-2 gap-8 items-start">
            {{-- Card Preview --}}
            <div class="flex justify-center">
                <div id="business-card" class="relative w-[350px] h-[500px] rounded-2xl overflow-hidden shadow-2xl select-none"
                    style="background: linear-gradient(160deg, #0c0c1d 0%, #1a1040 40%, #0f2940 100%);">
                    {{-- Subtle grain texture overlay --}}
                    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url(\"data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E\")"></div>

                    {{-- Decorative glow --}}
                    <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-gradient-to-br from-orange-500/15 to-amber-500/5 blur-[80px] pointer-events-none"></div>
                    <div class="absolute -bottom-20 -left-20 w-60 h-60 rounded-full bg-gradient-to-tr from-orange-500/10 to-transparent blur-[60px] pointer-events-none"></div>

                    {{-- Top accent bar --}}
                    <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-amber-400/70 to-transparent"></div>

                    {{-- Decorative corner elements --}}
                    <div class="absolute top-6 right-6 w-8 h-8 border-t border-r border-white/5 rounded-tr-lg"></div>
                    <div class="absolute bottom-6 left-6 w-8 h-8 border-b border-l border-white/5 rounded-bl-lg"></div>

                    {{-- Content --}}
                    <div class="relative z-10 h-full flex flex-col items-center justify-between px-10 py-12">
                        {{-- Top spacer --}}
                        <div></div>

                        {{-- Main content --}}
                        <div class="flex flex-col items-center text-center">
                            {{-- Ornamental line --}}
                            <div class="flex items-center gap-3 mb-6">
                                <span class="block w-8 h-px bg-gradient-to-r from-transparent to-amber-400/40"></span>
                                <span class="block w-1.5 h-1.5 rounded-full bg-amber-400/50"></span>
                                <span class="block w-8 h-px bg-gradient-to-l from-transparent to-amber-400/40"></span>
                            </div>

                            {{-- Name in elegant script --}}
                            <h2 id="card-name-display" class="text-white text-center leading-tight"
                                style="font-family: 'Great Vibes', 'Brush Script MT', cursive; font-size: 2.6rem; font-weight: 400; text-shadow: 0 2px 20px rgba(0,0,0,0.4);">
                                {{ $shortName }}
                            </h2>

                            {{-- Subtitle accent line --}}
                            <div class="mt-6 mb-7 flex items-center gap-2">
                                <span class="block w-12 h-px bg-gradient-to-r from-amber-400/20 via-amber-400/50 to-amber-400/20"></span>
                                <span class="block w-4 h-px bg-amber-400/30"></span>
                                <span class="block w-12 h-px bg-gradient-to-r from-amber-400/20 via-amber-400/50 to-amber-400/20"></span>
                            </div>

                            {{-- QR Code --}}
                            <div id="qrcode-container" class="bg-white/95 rounded-lg p-1.5 shadow-xl">
                                <canvas id="qrcode-canvas" width="140" height="140"></canvas>
                            </div>
                        </div>

                        {{-- Branding --}}
                        <div class="text-center">
                            <div class="w-full h-px bg-gradient-to-r from-transparent via-white/10 to-transparent mb-3"></div>
                            <p class="text-[10px] tracking-[0.25em] uppercase text-white/20 font-medium">Powered by</p>
                            <p class="text-sm font-semibold text-white/60 tracking-wider mt-0.5" style="font-family: 'Playfair Display', serif;">{{ $appName }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Controls --}}
            <div class="space-y-5">
                <div class="rounded-xl bg-white dark:bg-white/5 border border-black/5 dark:border-white/10 p-5 space-y-4">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-white/70">Card Details</h3>

                    <div>
                        <label class="block text-xs text-gray-500 dark:text-white/40 mb-1.5 font-medium">Name on Card</label>
                        <input type="text" id="card-name-input" value="{{ $fullName }}" maxlength="30"
                            class="w-full px-3 py-2 rounded-lg border border-black/10 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-gray-700 dark:text-white/70 focus:outline-none focus:ring-2 focus:ring-orange-500/40">
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 dark:text-white/40 mb-1.5 font-medium">Portfolio URL</label>
                        <input type="url" id="card-url-input" value="{{ $portfolioUrl }}" placeholder="https://example.com"
                            class="w-full px-3 py-2 rounded-lg border border-black/10 dark:border-white/10 bg-white dark:bg-white/5 text-sm text-gray-700 dark:text-white/70 focus:outline-none focus:ring-2 focus:ring-orange-500/40">
                    </div>

                    <button id="download-btn"
                        class="w-full py-3 bg-orange-500 hover:bg-orange-600 text-white rounded-xl font-medium text-sm transition-all duration-200 active:scale-[0.98] flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Download Business Card
                    </button>
                </div>

                <div class="rounded-xl bg-white dark:bg-white/5 border border-black/5 dark:border-white/10 p-5">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-white/70 mb-2">Tips</h3>
                    <ul class="text-xs text-gray-500 dark:text-white/40 space-y-1.5">
                        <li class="flex items-start gap-2">
                            <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Share your card on social media, email signatures, or print it
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            The QR code links directly to your portfolio page
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Download as PNG and use it anywhere
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
@vite('resources/js/pages/business-card.js')
@endpush

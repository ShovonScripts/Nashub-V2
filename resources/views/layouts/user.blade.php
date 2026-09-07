<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth"
    x-data="{
        dark: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
        sidebarOpen: false,
        init() {
            this.$watch('dark', val => {
                document.documentElement.classList.toggle('dark', val);
                localStorage.setItem('theme', val ? 'dark' : 'light');
            });
            document.documentElement.classList.toggle('dark', this.dark);
        }
    }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - ' . config('app.name'))</title>
    
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script nonce="{{ $cspNonce ?? '' }}">
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh text-[var(--text-primary)] antialiased min-h-[100dvh] overflow-x-hidden transition-colors duration-300 font-sans">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[9999] focus:px-4 focus:py-2 focus:bg-orange-500 focus:text-white focus:rounded-lg focus:outline-none">Skip to main content</a>

    @if(!empty($announcement_text) && ($announcement_enabled ?? false))
    <div class="fixed top-0 left-0 right-0 z-[55] h-10 bg-gradient-to-r from-orange-600 via-amber-500 to-orange-600 overflow-hidden shadow-lg shadow-orange-500/20">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,transparent_0%,rgba(255,255,255,0.08)_50%,transparent_100%)] pointer-events-none"></div>
        <div class="absolute inset-y-0 left-0 w-8 sm:w-12 bg-gradient-to-r from-orange-600 to-transparent z-10 pointer-events-none"></div>
        <div class="absolute inset-y-0 right-0 w-8 sm:w-12 bg-gradient-to-l from-orange-600 to-transparent z-10 pointer-events-none"></div>
        <div class="announcement-track flex items-center h-full" style="width: max-content;">
            <span class="inline-flex items-center gap-2.5 text-white text-sm font-medium tracking-wide px-8 whitespace-nowrap">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                <span>{{ $announcement_text }}</span>
            </span>
            <span class="inline-flex items-center gap-2.5 text-white text-sm font-medium tracking-wide px-8 whitespace-nowrap" aria-hidden="true">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                <span>{{ $announcement_text }}</span>
            </span>
            <span class="inline-flex items-center gap-2.5 text-white text-sm font-medium tracking-wide px-8 whitespace-nowrap" aria-hidden="true">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                <span>{{ $announcement_text }}</span>
            </span>
            <span class="inline-flex items-center gap-2.5 text-white text-sm font-medium tracking-wide px-8 whitespace-nowrap" aria-hidden="true">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                <span>{{ $announcement_text }}</span>
            </span>
        </div>
    </div>
    @endif


    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 bg-white/30 dark:bg-transparent"></div>
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-orange-500/3 rounded-full blur-[120px] animate-float dark:bg-orange-500/2"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-orange-600/3 rounded-full blur-[100px] animate-float-delay dark:bg-orange-600/2"></div>
    </div>

    {{-- Mobile sidebar overlay --}}
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed left-0 right-0 bottom-0 bg-black/50 z-40 lg:hidden" style="top: {{ (!empty($announcement_text) && ($announcement_enabled ?? false)) ? '40px' : '0px' }}" @click="sidebarOpen = false" x-cloak></div>

    {{-- Mobile sidebar drawer --}}
    <div x-show="sidebarOpen" x-transition:enter="transition-transform ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform ease-in duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed left-0 bottom-0 w-72 glass-strong border-r border-black/5 dark:border-white/5 z-50 lg:hidden flex flex-col" style="top: {{ (!empty($announcement_text) && ($announcement_enabled ?? false)) ? '40px' : '0px' }}" x-cloak>
        <div class="p-6 border-b border-black/5 dark:border-white/5">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 bg-orange-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <span class="text-lg font-bold text-black dark:text-white">NasHub</span>
                        <p class="text-xs text-gray-500 dark:text-white/30">User Dashboard</p>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="p-3 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

            {{-- Overview --}}
            <p class="px-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Overview</p>
            <a href="{{ route('user.dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.dashboard') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 18v-6a2 2 0 012-2h10a2 2 0 012 2v6m-9 4h6"></path></svg>
                Dashboard
            </a>

            {{-- Portfolio --}}
            <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Portfolio</p>
            <a href="{{ route('user.profile.edit') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.profile.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                My Profile
            </a>
            <a href="{{ route('user.media.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.media.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Media Library
            </a>

            {{-- Domain & Billing --}}
            <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Domain &amp; Billing</p>
            <a href="{{ route('user.packages.choose') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.packages.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                Domain &amp; Pricing
            </a>
            <a href="{{ route('user.payments.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.payments.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                Payments
            </a>

            {{-- Features --}}
            <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Features</p>
            <a href="{{ route('user.addons.index') }}" @click="sidebarOpen = false" class="relative flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.addons.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Add-ons
            </a>
            <a href="{{ route('user.business-card') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.business-card') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0l-2 2m2-2l2 2m-2-2v8m-6-5h.01M16 11h.01M16 14h.01"></path></svg>
                Business Card
            </a>

            {{-- Support --}}
            <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Support</p>
            <a href="{{ route('user.applications.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.applications.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Applications
                @if(isset($userPendingApplicationCount) && $userPendingApplicationCount > 0)
                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $userPendingApplicationCount }}</span>
                @endif
            </a>
            <a href="{{ route('user.update-requests.index') }}" @click="sidebarOpen = false" class="relative flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.update-requests.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Update Requests
                @if(isset($pendingUpdateCount) && $pendingUpdateCount > 0)
                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $pendingUpdateCount }}</span>
                @endif
            </a>

            {{-- Support Tickets --}}
            <a href="{{ route('user.support-tokens.index') }}"
            @click="sidebarOpen = false"
            class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.support-tokens.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">

                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M8 10h8M8 14h5M9 3h6a2 2 0 012 2v1h1a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h1V5a2 2 0 012-2z"/>
                </svg>

                Support Tickets
                @if(isset($userOpenTicketCount) && $userOpenTicketCount > 0)
                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $userOpenTicketCount }}</span>
                @endif
            </a>

                {{-- Help Center --}}
                <a href="{{ route('user.help') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.help') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Help Center
                </a>

                {{-- Account --}}
                <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Account</p>
                <a href="{{ route('user.account.change-password') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.account.change-password') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    Change Password
                </a>
        </nav>

        <div class="p-4 border-t border-black/5 dark:border-white/5">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 bg-orange-500 flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm text-gray-700 dark:text-white/80 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 dark:text-white/40 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="min-h-[100dvh] flex relative z-10" style="margin-top: {{ (!empty($announcement_text) && ($announcement_enabled ?? false)) ? '40px' : '0px' }}">
        {{-- Desktop sidebar --}}
        <aside class="w-72 glass border-r border-black/5 dark:border-white/5 fixed inset-y-0 left-0 hidden lg:flex flex-col" style="top: {{ (!empty($announcement_text) && ($announcement_enabled ?? false)) ? '40px' : '0px' }}">
            <div class="p-6 border-b border-black/5 dark:border-white/5">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 bg-orange-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <span class="text-lg font-bold text-black dark:text-white">NasHub</span>
                        <p class="text-xs text-gray-500 dark:text-white/30">User Dashboard</p>
                    </div>
                </a>
            </div>

            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

                {{-- Overview --}}
                <p class="px-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Overview</p>
                <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.dashboard') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 18v-6a2 2 0 012-2h10a2 2 0 012 2v6m-9 4h6"></path></svg>
                    Dashboard
                </a>

                {{-- Portfolio --}}
                <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Portfolio</p>
                <a href="{{ route('user.profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.profile.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    My Profile
                </a>
                <a href="{{ route('user.media.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.media.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Media Library
                </a>

                {{-- Domain & Billing --}}
                <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Domain &amp; Billing</p>
                <a href="{{ route('user.packages.choose') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.packages.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                    Domain &amp; Pricing
                </a>
                <a href="{{ route('user.payments.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.payments.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    Payments
                </a>

                {{-- Features --}}
                <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Features</p>
                <a href="{{ route('user.addons.index') }}" class="relative flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.addons.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Add-ons
                </a>
                <a href="{{ route('user.business-card') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.business-card') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0l-2 2m2-2l2 2m-2-2v8m-6-5h.01M16 11h.01M16 14h.01"></path></svg>
                    Business Card
                </a>

                {{-- Support --}}
                <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Support</p>
                <a href="{{ route('user.applications.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.applications.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Applications
                    @if(isset($userPendingApplicationCount) && $userPendingApplicationCount > 0)
                    <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $userPendingApplicationCount }}</span>
                    @endif
                </a>
                <a href="{{ route('user.update-requests.index') }}" class="relative flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.update-requests.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Update Requests
                    @if(isset($pendingUpdateCount) && $pendingUpdateCount > 0)
                    <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $pendingUpdateCount }}</span>
                    @endif
                </a>

                {{-- Support Tickets --}}
                <a href="{{ route('user.support-tokens.index') }}"
            class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.support-tokens.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">

                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M8 10h8M8 14h5M9 3h6a2 2 0 012 2v1h1a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h1V5a2 2 0 012-2z"/>
                </svg>

                Support Tickets
                @if(isset($userOpenTicketCount) && $userOpenTicketCount > 0)
                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $userOpenTicketCount }}</span>
                @endif
            </a>

                {{-- Help Center --}}
                <a href="{{ route('user.help') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.help') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Help Center
                </a>

                {{-- Account --}}
                <p class="px-4 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-gray-400 dark:text-white/20">Account</p>
                <a href="{{ route('user.account.change-password') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm sm:text-[13px] text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('user.account.change-password') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    Change Password
                </a>
            </nav>

            <div class="p-4 border-t border-black/5 dark:border-white/5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 bg-orange-500 flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm text-gray-700 dark:text-white/80 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400 dark:text-white/40 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <button @click="dark = !dark" class="p-3 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 dark:text-white/40 hover:text-orange-500" title="Toggle theme">
                            <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                            <svg x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </button>
                        <a href="{{ route('home') }}" class="p-3 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 dark:text-white/40 hover:text-orange-500" title="View Site">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-3 rounded-xl hover:bg-orange-500/5 transition text-gray-400 dark:text-white/40 hover:text-orange-500" title="Logout">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 lg:ml-72 max-w-full">
            <header class="bg-white/70 dark:bg-black/60 border border-black/5 dark:border-white/5 shadow-lg shadow-black/5 dark:shadow-white/5 px-4 sm:px-6 py-3 sm:py-3.5 rounded-2xl flex justify-between items-center sticky z-30 backdrop-blur-xl gap-2 mx-3 sm:mx-6 lg:mx-8 mt-4 mb-4 sm:mb-6" style="top: {{ (!empty($announcement_text) && ($announcement_enabled ?? false)) ? '56px' : '16px' }}">
                <div class="flex items-center gap-2 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2.5 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-600 dark:text-white/60 flex-shrink-0" title="Open menu">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h1 class="text-base sm:text-xl font-bold text-gray-800 dark:text-white/90 truncate font-heading">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-1 sm:gap-2 flex-shrink-0">
                    {{-- Notification Bell --}}
                    <a href="{{ route('user.applications.index') }}" class="relative p-2.5 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 dark:text-white/40 hover:text-orange-500" title="Notifications">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        @php $totalUserNotifications = ($pendingUpdateCount ?? 0) + ($userOpenTicketCount ?? 0) + ($userPendingApplicationCount ?? 0); @endphp
                        @if($totalUserNotifications > 0)
                        <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-orange-500 text-[9px] font-bold text-white flex items-center justify-center">{{ $totalUserNotifications > 9 ? '9+' : $totalUserNotifications }}</span>
                        @endif
                    </a>
                    <button @click="dark = !dark" class="hidden sm:flex p-2.5 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 dark:text-white/40" title="Toggle theme">
                        <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        <svg x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </button>
                    <span class="text-sm text-gray-500 dark:text-white/50 hidden md:block">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-2.5 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 dark:text-white/40 hover:text-orange-500" title="Logout">
                            <svg class="w-5 h-5 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span class="hidden sm:inline text-sm text-gray-400 dark:text-white/40 hover:text-orange-500 transition whitespace-nowrap">Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <main id="main-content" class="p-3 sm:p-6 lg:p-8 overflow-x-hidden">
                @php
                    $profile = $profile ?? auth()->user()->profile;
                    $latestApp = auth()->user()->applications()->latest()->first();
                    $sectionsCount = $profile?->sections?->count() ?? 0;
                    $hasSections = $sectionsCount > 0;
                    $hasPaidSetup = $profile && auth()->user()->payments()->where('type', \App\Models\Payment::TYPE_SETUP_FEE)->where('status', \App\Models\Payment::STATUS_COMPLETED)->exists();
                    $hasDesignPrefs = $latestApp && !is_null($latestApp->design_preferences);
                    $steps = [
                        ['key' => 'profile', 'label' => 'Profile', 'route' => 'user.profile.create', 'done' => (bool) $profile],
                        ['key' => 'sections', 'label' => 'Sections', 'route' => 'user.profile.edit', 'done' => $hasSections],
                        ['key' => 'domain', 'label' => 'Domain', 'route' => 'user.packages.choose', 'done' => $profile && $profile->domain_type],
                        ['key' => 'payment', 'label' => 'Payment', 'route' => 'user.packages.choose', 'done' => $hasPaidSetup],
                        ['key' => 'design', 'label' => 'Design', 'route' => 'user.applications.create', 'done' => $hasDesignPrefs],
                        ['key' => 'live', 'label' => 'Live!', 'route' => $profile?->portfolio_url ? url($profile->portfolio_url) : '#', 'done' => $profile && $profile->status === 'live'],
                    ];
                    $currentStep = collect($steps)->search(fn($s) => !$s['done']) ?: count($steps);
                    $showProgress = $currentStep < count($steps);
                @endphp

                @if($showProgress && !request()->routeIs('user.dashboard'))
                <div class="mb-6 animate-slide-up">
                    <div class="glass-card p-3 sm:p-4">
                        <div class="flex items-center justify-between gap-1 sm:gap-2">
                            @foreach($steps as $i => $step)
                            <div class="flex items-center gap-0.5 sm:gap-1.5 flex-1 min-w-0">
                                <div class="w-5 h-5 sm:w-7 sm:h-7 rounded-full flex items-center justify-center flex-shrink-0 text-[9px] sm:text-xs font-bold
                                    {{ $step['done'] ? 'bg-green-500 text-white' : ($i + 1 === $currentStep ? 'bg-orange-500 text-white ring-2 ring-orange-500/30' : 'bg-white/10 text-gray-400') }}">
                                    @if($step['done'])
                                    <svg class="w-2.5 h-2.5 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                    @else
                                    {{ $i + 1 }}
                                    @endif
                                </div>
                                <span class="text-[9px] sm:text-xs font-medium truncate
                                    {{ $step['done'] ? 'text-green-400' : ($i + 1 === $currentStep ? 'text-orange-400' : 'text-gray-500') }}">
                                    {{ $step['label'] }}
                                </span>
                                @if($i < count($steps) - 1)
                                <div class="flex-1 h-px mx-0.5 sm:mx-1.5 {{ $step['done'] ? 'bg-green-500/50' : 'bg-white/10' }}"></div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="show = false" class="glass bg-green-500/10 border-green-500/20 text-green-600 dark:text-green-400 px-4 sm:px-6 py-4 rounded-2xl mb-6 animate-slide-down flex items-center gap-3 cursor-pointer">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-sm">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="show = false" class="glass bg-red-500/5 border-red-500/20 text-red-600 dark:text-red-400 px-4 sm:px-6 py-4 rounded-2xl mb-6 animate-slide-down flex items-center gap-3 cursor-pointer">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-sm">{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 7000)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="show = false" class="glass bg-red-500/5 border-red-500/20 text-red-600 dark:text-red-400 px-4 sm:px-6 py-4 rounded-2xl mb-6 animate-slide-down cursor-pointer">
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session()->has('impersonate_admin_id'))
                    <div class="mb-6 p-4 bg-amber-500/10 border border-amber-500/20 rounded-xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            <span class="text-sm text-amber-400 font-medium">Impersonating {{ auth()->user()->name }}</span>
                        </div>
                        <a href="{{ route('admin.users.impersonate.leave') }}" class="text-sm px-4 py-1.5 bg-amber-500/20 hover:bg-amber-500/30 text-amber-400 rounded-lg transition">Switch Back</a>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script nonce="{{ $cspNonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>

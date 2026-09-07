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
    <title>@yield('title', 'Admin - ' . config('app.name'))</title>
    <script nonce="{{ $cspNonce ?? '' }}">
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh text-[var(--text-primary)] antialiased min-h-screen overflow-x-hidden transition-colors duration-300">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[9999] focus:px-4 focus:py-2 focus:bg-orange-500 focus:text-white focus:rounded-lg focus:outline-none">Skip to main content</a>
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 bg-white/30 dark:bg-transparent"></div>
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-orange-500/3 rounded-full blur-[120px] animate-float dark:bg-orange-500/2"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-orange-600/3 rounded-full blur-[100px] animate-float-delay dark:bg-orange-600/2"></div>
    </div>

    {{-- Mobile sidebar overlay --}}
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/50 z-40 lg:hidden" @click="sidebarOpen = false" x-cloak></div>

    {{-- Mobile sidebar drawer --}}
    <div x-show="sidebarOpen" x-transition:enter="transition-transform ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform ease-in duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 w-72 glass-strong border-r border-black/5 dark:border-white/5 z-50 lg:hidden flex flex-col" x-cloak>
        <div class="p-6 border-b border-black/5 dark:border-white/5">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 bg-orange-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <span class="text-lg font-bold text-black dark:text-white">NasHub</span>
                        <p class="text-xs text-gray-500 dark:text-white/30">Admin Panel</p>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="p-2 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <p class="px-4 pt-3 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Main</p>
            <a href="{{ route('admin.dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 18v-6a2 2 0 012-2h10a2 2 0 012 2v6m-9 4h6"></path></svg>
                Dashboard
            </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Manage</p>
            <a href="{{ route('admin.users.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.users.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Users
            </a>
            <a href="{{ route('admin.admins.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.admins.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Admins
            </a>
            <a href="{{ route('admin.profiles.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.profiles.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Profiles
            </a>
            <a href="{{ route('admin.applications.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.applications.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Applications
                @if(isset($adminPendingApplicationCount) && $adminPendingApplicationCount > 0)
                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminPendingApplicationCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.update-requests.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.update-requests.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Update Requests
                @if(isset($adminPendingUpdateRequestCount) && $adminPendingUpdateRequestCount > 0)
                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminPendingUpdateRequestCount }}</span>
                @endif
            </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Support</p>
            <a href="{{ route('admin.support-tokens.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.support-tokens.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h8M8 14h5M9 3h6a2 2 0 012 2v1h1a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h1V5a2 2 0 012-2z"></path></svg>
                Support Tickets
                @if(isset($adminOpenTicketCount) && $adminOpenTicketCount > 0)
                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminOpenTicketCount }}</span>
                @endif
            </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Requests</p>
            <a href="{{ route('admin.website-requests.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.website-requests.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                Website Requests
                @if(isset($adminPendingWebsiteRequestCount) && $adminPendingWebsiteRequestCount > 0)
                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminPendingWebsiteRequestCount }}</span>
                @endif
            </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Finance</p>
            <a href="{{ route('admin.payments.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.payments.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                Payments
            </a>
            <a href="{{ route('admin.coupons.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.coupons.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A 2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                Coupons
            </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Finance</p>
            <a href="{{ route('admin.payments.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.payments.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                Payments
            </a>
            <a href="{{ route('admin.coupons.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.coupons.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                Coupons
            </a>
            <a href="{{ route('admin.referrals.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.referrals.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 21h16a1 1 0 001-1v-8a1 1 0 00-1-1H4a1 1 0 00-1 1v8a1 1 0 001 1zm0 0M5 11V7a2 2 0 012-2h10a2 2 0 012 2v4M12 13v8"/></svg>
                Referrals
            </a>
            <a href="{{ route('admin.pricing.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.pricing.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pricing
            </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Content</p>
            <a href="{{ route('admin.blog.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.blog.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                Blog Posts
            </a>
            <a href="{{ route('admin.addons.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.addons.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Add-ons
            </a>
            <a href="{{ route('admin.page-settings.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.page-settings.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Page Heroes
            </a>
            <a href="{{ route('admin.home-hero.edit') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.home-hero.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Home Hero
            </a>
            <a href="{{ route('admin.overview-video.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.overview-video.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Overview Video
            </a>
            <a href="{{ route('admin.testimonials.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.testimonials.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                Testimonials
            </a>
            <a href="{{ route('admin.settings.branding') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.settings.branding') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Branding
            </a>
            <a href="{{ route('admin.settings.pricing-banners') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.settings.pricing-banners') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                Pricing Banners
            </a>
            <a href="{{ route('admin.contact-submissions.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.contact-submissions.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Contact Messages
                @if(isset($adminUnreadMessageCount) && $adminUnreadMessageCount > 0)
                <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminUnreadMessageCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.announcement.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.announcement.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                Announcement Bar
            </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Analytics</p>
                <a href="{{ route('admin.reports.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.reports.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Reports
                </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">System</p>
                <a href="{{ route('admin.notifications.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.notifications.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    Notifications
                    @if(isset($adminUnreadNotificationCount) && $adminUnreadNotificationCount > 0)
                    <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminUnreadNotificationCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.notification-preferences.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.notification-preferences.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    Notification Prefs
                </a>
                <a href="{{ route('admin.audits.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.audits.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Audit Log
                </a>
            <a href="{{ route('admin.seo.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.seo.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                SEO Manager
            </a>
            <a href="{{ route('admin.settings.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.settings.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Settings
            </a>
        </nav>
        <div class="p-4 border-t border-black/5 dark:border-white/5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-orange-500 flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <span class="text-sm text-gray-500 dark:text-white/60 truncate">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </div>

    <div class="min-h-screen flex relative z-10">
        {{-- Desktop sidebar --}}
        <aside class="w-72 glass border-r border-black/5 dark:border-white/5 fixed h-full hidden lg:flex flex-col">
            <div class="p-6 border-b border-black/5 dark:border-white/5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 bg-orange-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <span class="text-lg font-bold text-black dark:text-white">NasHub</span>
                        <p class="text-xs text-gray-500 dark:text-white/30">Admin Panel</p>
                    </div>
                </a>
            </div>

            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <p class="px-4 pt-3 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Main</p>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 18v-6a2 2 0 012-2h10a2 2 0 012 2v6m-9 4h6"></path></svg>
                    Dashboard
                </a>

                <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Manage</p>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.users.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Users
                </a>
                <a href="{{ route('admin.admins.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.admins.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Admins
                </a>
                <a href="{{ route('admin.profiles.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.profiles.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Profiles
                </a>
                <a href="{{ route('admin.applications.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.applications.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Applications
                    @if(isset($adminPendingApplicationCount) && $adminPendingApplicationCount > 0)
                    <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminPendingApplicationCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.update-requests.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.update-requests.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Update Requests
                    @if(isset($adminPendingUpdateRequestCount) && $adminPendingUpdateRequestCount > 0)
                    <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminPendingUpdateRequestCount }}</span>
                    @endif
                </a>

                <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Support</p>
                <a href="{{ route('admin.support-tokens.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.support-tokens.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h8M8 14h5M9 3h6a2 2 0 012 2v1h1a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h1V5a2 2 0 012-2z"></path></svg>
                    Support Tickets
                    @if(isset($adminOpenTicketCount) && $adminOpenTicketCount > 0)
                    <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminOpenTicketCount }}</span>
                    @endif
                </a>

                <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Requests</p>
                <a href="{{ route('admin.website-requests.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.website-requests.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    Website Requests
                    @if(isset($adminPendingWebsiteRequestCount) && $adminPendingWebsiteRequestCount > 0)
                    <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminPendingWebsiteRequestCount }}</span>
                    @endif
                </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Finance</p>
            <a href="{{ route('admin.payments.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.payments.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                Payments
            </a>
            <a href="{{ route('admin.coupons.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.coupons.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                Coupons
            </a>
            <a href="{{ route('admin.referrals.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.referrals.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 21h16a1 1 0 001-1v-8a1 1 0 00-1-1H4a1 1 0 00-1 1v8a1 1 0 001 1zm0 0M5 11V7a2 2 0 012-2h10a2 2 0 012 2v4M12 13v8"/></svg>
                Referrals
            </a>
            <a href="{{ route('admin.pricing.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.pricing.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pricing
            </a>

            <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Content</p>
            <a href="{{ route('admin.blog.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.blog.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                Blog Posts
            </a>
                <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.testimonials.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                    Testimonials
                </a>
                <a href="{{ route('admin.settings.branding') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.settings.branding') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Branding
                </a>
                <a href="{{ route('admin.settings.pricing-banners') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.settings.pricing-banners') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    Pricing Banners
                </a>
                <a href="{{ route('admin.addons.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.addons.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Add-ons
                </a>
                <a href="{{ route('admin.page-settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.page-settings.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Page Heroes
                </a>
                <a href="{{ route('admin.home-hero.edit') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.home-hero.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Home Hero
                </a>
                <a href="{{ route('admin.overview-video.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.overview-video.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Overview Video
                </a>
                    <a href="{{ route('admin.contact-submissions.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.contact-submissions.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Contact Messages
                        @if(isset($adminUnreadMessageCount) && $adminUnreadMessageCount > 0)
                        <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminUnreadMessageCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.announcement.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.announcement.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                        Announcement Bar
                    </a>

                    <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">Analytics</p>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.reports.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Reports
                    </a>

                    <p class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30">System</p>
                    <a href="{{ route('admin.notifications.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.notifications.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Notifications
                        @if(isset($adminUnreadNotificationCount) && $adminUnreadNotificationCount > 0)
                        <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-500/20 text-orange-400">{{ $adminUnreadNotificationCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.notification-preferences.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.notification-preferences.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Notification Prefs
                    </a>
                    <a href="{{ route('admin.audits.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.audits.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        Audit Log
                    </a>
                <a href="{{ route('admin.seo.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.seo.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    SEO Manager
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm text-gray-600 dark:text-white/50 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('admin.settings.*') ? 'bg-orange-500/10 text-orange-500 border border-orange-500/20' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Settings
                </a>
            </nav>

            <div class="p-4 border-t border-black/5 dark:border-white/5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-orange-500 flex items-center justify-center text-sm font-bold text-white">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="text-sm text-gray-500 dark:text-white/60 truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <button @click="dark = !dark" class="p-2 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 dark:text-white/40 hover:text-orange-500" title="Toggle theme">
                            <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                            <svg x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </button>
                        <a href="{{ route('home') }}" class="p-2 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 dark:text-white/40 hover:text-orange-500" title="View Site">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-2 rounded-xl hover:bg-orange-500/5 transition text-gray-400 dark:text-white/40 hover:text-orange-500" title="Logout">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 lg:ml-72 max-w-full overflow-x-hidden">
            <header class="bg-white/70 dark:bg-transparent border-b border-black/5 dark:border-white/5 px-3 sm:px-6 lg:px-8 py-3 sm:py-4 flex justify-between items-center sticky top-0 z-30 backdrop-blur-xl gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2.5 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-600 dark:text-white/60 flex-shrink-0" title="Open menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h1 class="text-base sm:text-xl font-semibold text-gray-800 dark:text-white/90 truncate">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-1 sm:gap-3 flex-shrink-0">
                    <a href="{{ route('admin.support-tokens.index') }}" class="relative p-2.5 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-400 dark:text-white/40 hover:text-orange-500" title="Open Support Tickets">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        @php $totalAdminNotifications = ($adminPendingApplicationCount ?? 0) + ($adminPendingUpdateRequestCount ?? 0) + ($adminOpenTicketCount ?? 0) + ($adminUnreadMessageCount ?? 0) + ($adminUnreadNotificationCount ?? 0) + ($adminPendingWebsiteRequestCount ?? 0); @endphp
                        @if($totalAdminNotifications > 0)
                        <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-orange-500 text-[9px] font-bold text-white flex items-center justify-center">{{ $totalAdminNotifications > 9 ? '9+' : $totalAdminNotifications }}</span>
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

            <main id="main-content" class="p-3 sm:p-6 lg:p-8">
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

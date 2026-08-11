<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth"
    x-data="{
        dark: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
        open: false,
        scrolled: false,
        init() {
            this.$watch('dark', val => {
                document.documentElement.classList.toggle('dark', val);
                localStorage.setItem('theme', val ? 'dark' : 'light');
            });
            document.documentElement.classList.toggle('dark', this.dark);
        }
    }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh text-[var(--text-primary)] antialiased min-h-screen overflow-x-hidden transition-colors duration-300">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[9999] focus:px-4 focus:py-2 focus:bg-orange-500 focus:text-white focus:rounded-lg focus:outline-none">Skip to main content</a>
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute inset-0 bg-noise"></div>
        <div class="hidden sm:block absolute top-0 left-0 w-[400px] h-[400px] bg-gradient-to-br from-orange-500/10 via-orange-400/5 to-transparent blur-[100px] animate-corner-glow dark:from-orange-500/5 dark:via-orange-400/3 dark:to-transparent"></div>
        <div class="hidden sm:block absolute top-0 right-0 w-[350px] h-[350px] bg-gradient-to-bl from-amber-500/8 via-orange-400/5 to-transparent blur-[90px] animate-corner-glow-delay dark:from-orange-500/3 dark:via-orange-400/2 dark:to-transparent"></div>
        <div class="hidden sm:block absolute bottom-0 left-0 w-[300px] h-[300px] bg-gradient-to-tr from-orange-600/8 via-orange-500/4 to-transparent blur-[80px] animate-corner-glow dark:from-orange-500/3 dark:via-orange-500/2 dark:to-transparent"></div>
        <div class="hidden sm:block absolute bottom-0 right-0 w-[350px] h-[350px] bg-gradient-to-tl from-amber-600/8 via-orange-400/5 to-transparent blur-[90px] animate-corner-glow-delay dark:from-orange-500/3 dark:via-orange-400/2 dark:to-transparent"></div>
        <div class="dark:hidden absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
        <div class="absolute opacity-[0.015] animate-grid dark:opacity-[0.03]" style="inset:0;background-image:linear-gradient(rgba(251,146,60,0.3) 1px, transparent 1px),linear-gradient(90deg, rgba(251,146,60,0.3) 1px, transparent 1px);background-size:60px 60px;"></div>
    </div>

    @if(!empty($siteSettings['announcement_text']) && ($siteSettings['announcement_enabled'] ?? false))
    <div class="fixed top-0 left-0 right-0 z-[55] h-10 bg-gradient-to-r from-orange-600 via-amber-500 to-orange-600 overflow-hidden shadow-lg shadow-orange-500/20">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,transparent_0%,rgba(255,255,255,0.08)_50%,transparent_100%)] pointer-events-none"></div>
        <div class="absolute inset-y-0 left-0 w-8 sm:w-12 bg-gradient-to-r from-orange-600 to-transparent z-10 pointer-events-none"></div>
        <div class="absolute inset-y-0 right-0 w-8 sm:w-12 bg-gradient-to-l from-orange-600 to-transparent z-10 pointer-events-none"></div>
        <div class="relative h-full flex items-center overflow-hidden">
            <div class="announcement-scroll whitespace-nowrap flex items-center h-full px-4 flex-shrink-0">
                <span class="inline-flex items-center gap-2.5 text-white text-sm font-medium tracking-wide px-4">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    <span>{{ $siteSettings['announcement_text'] }}</span>
                </span>
            </div>
            <div class="announcement-scroll announcement-scroll-second whitespace-nowrap flex items-center h-full px-4 flex-shrink-0" aria-hidden="true">
                <span class="inline-flex items-center gap-2.5 text-white text-sm font-medium tracking-wide px-4">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    <span>{{ $siteSettings['announcement_text'] }}</span>
                </span>
            </div>
        </div>
    </div>
    @endif

    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500" x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = (window.scrollY > 50)"
        :style="`margin-top: {{ (!empty($siteSettings['announcement_text']) && ($siteSettings['announcement_enabled'] ?? false)) ? '40px' : '0px' }}`">
        <div class="absolute inset-0 transition-all duration-500" :class="scrolled ? 'bg-white/80 dark:bg-[#050505]/80 backdrop-blur-xl border-b border-black/5 dark:border-white/5' : 'bg-transparent'"></div>
        <div class="relative max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group relative z-10">
                    @if($siteSettings['logo'])
                    <img src="{{ asset($siteSettings['logo']) }}" alt="{{ $siteSettings['name'] }}" loading="lazy" class="h-8 w-auto object-contain group-hover:opacity-80 transition-opacity">
                    @else
                    <div class="w-10 h-10 bg-orange-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-xl font-bold text-black dark:text-white">{{ $siteSettings['name'] }}</span>
                    @endif
                </a>

                <div class="hidden md:flex items-center gap-1 relative z-10">
                    <a href="{{ route('home') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('home') ? 'text-orange-500 dark:text-white bg-black/5 dark:bg-white/5' : '' }}">Home</a>
                    <a href="{{ route('showcase') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('showcase') ? 'text-orange-500 dark:text-white bg-black/5 dark:bg-white/5' : '' }}">Showcase</a>
                    <a href="{{ route('pricing') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('pricing') ? 'text-orange-500 dark:text-white bg-black/5 dark:bg-white/5' : '' }}">Pricing</a>
                    <a href="{{ route('how-it-works') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('how-it-works') ? 'text-orange-500 dark:text-white bg-black/5 dark:bg-white/5' : '' }}">How It Works</a>
                    <a href="https://studio.nasdigital.uk/" target="_blank" rel="noopener noreferrer" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300">Services</a>
                    <a href="{{ route('blog.index') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('blog.*') ? 'text-orange-500 dark:text-white bg-black/5 dark:bg-white/5' : '' }}">Blog</a>
                    <a href="{{ route('contact') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('contact') ? 'text-orange-500 dark:text-white bg-black/5 dark:bg-white/5' : '' }}">Contact</a>
                </div>

                <div class="hidden md:flex items-center gap-2 relative z-10">
                    <button @click="dark = !dark" class="p-3 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-500 dark:text-white/40 hover:text-orange-500" title="Toggle theme">
                        <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        <svg x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </button>
                    @auth
                        <a href="{{ route('user.dashboard') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-400 dark:text-white/40 hover:text-orange-500 dark:hover:text-orange-400 hover:bg-orange-500/5 transition-all duration-300">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm px-6 py-2.5">Get Started</a>
                    @endauth
                </div>

                <button @click="open = !open" class="md:hidden p-3 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition relative z-10">
                    <svg class="w-6 h-6 text-gray-600 dark:text-white transition-transform duration-300" :class="{ 'rotate-90': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="md:hidden absolute top-full left-0 right-0 bg-white/90 dark:bg-[#050505]/90 backdrop-blur-xl border-b border-black/5 dark:border-white/5 max-h-[80vh] overflow-y-auto" @click.away="open = false">
            <div class="px-6 py-5 space-y-1 safe-bottom">
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Home</a>
                <a href="{{ route('showcase') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Showcase</a>
                <a href="{{ route('pricing') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Pricing</a>
                <a href="{{ route('how-it-works') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">How It Works</a>
                <a href="https://studio.nasdigital.uk/" target="_blank" rel="noopener noreferrer" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Services</a>
                <a href="{{ route('blog.index') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Blog</a>
                <a href="{{ route('contact') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Contact</a>
                <div class="divider my-3"></div>
                <button @click="dark = !dark" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:bg-black/5 dark:hover:bg-white/5 transition">
                    <svg x-show="!dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    <svg x-show="dark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="text-sm" x-text="dark ? 'Light Mode' : 'Dark Mode'"></span>
                </button>
                @auth
                    <a href="{{ route('user.dashboard') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-3 rounded-xl text-orange-500 dark:text-orange-400 hover:bg-orange-500/5 transition" @click="open = false">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Login</a>
                    <a href="{{ route('register') }}" class="block btn-primary text-center mt-3" @click="open = false">Get Started</a>
                @endauth
            </div>
        </div>
    </nav>

    <main id="main-content" class="relative z-10 min-h-screen flex items-center justify-center p-4 pt-24">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 group">
                    <div class="w-12 h-12 bg-orange-500 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-3xl font-bold tracking-tight text-[var(--text-primary)]">NasHub</span>
                </a>
            </div>

            <div class="relative">
                <div class="glass-strong p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </main>

    <script nonce="{{ $cspNonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>
</body>
</html>

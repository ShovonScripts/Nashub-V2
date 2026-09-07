<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth"
    x-data="{
        dark: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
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
    <title>@yield('title', $siteSettings['title'])</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['description'])">
    @if(isset($seoMeta) && $seoMeta)
        @if($seoMeta->keywords)<meta name="keywords" content="{{ $seoMeta->keywords }}">@endif
        <link rel="canonical" href="{{ $seoMeta->canonical_url ?? url()->current() }}">
        @if($seoMeta->robots)<meta name="robots" content="{{ $seoMeta->robots }}">@endif
        @if($seoMeta->og_title || $seoMeta->title)
        <meta property="og:title" content="{{ $seoMeta->og_title ?? $seoMeta->title }}">
        @endif
        @if($seoMeta->og_description || $seoMeta->description)
        <meta property="og:description" content="{{ $seoMeta->og_description ?? $seoMeta->description }}">
        @endif
        @if($seoMeta->og_image)
        <meta property="og:image" content="{{ $seoMeta->og_image }}">
        @endif
        <meta property="og:type" content="{{ $seoMeta->og_type ?? 'website' }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
        <meta property="og:site_name" content="{{ $siteSettings['name'] }}">
        <meta name="twitter:card" content="summary_large_image">
        @if($seoMeta->og_title || $seoMeta->title)
        <meta name="twitter:title" content="{{ $seoMeta->og_title ?? $seoMeta->title }}">
        @endif
        @if($seoMeta->og_description || $seoMeta->description)
        <meta name="twitter:description" content="{{ $seoMeta->og_description ?? $seoMeta->description }}">
        @endif
        @if($seoMeta->og_image)
        <meta name="twitter:image" content="{{ $seoMeta->og_image }}">
        @endif
        @if($seoMeta->schema_markup && is_array($seoMeta->schema_markup))
        <script type="application/ld+json" nonce="{{ $cspNonce ?? '' }}">{!! json_encode($seoMeta->schema_markup) !!}</script>
        @endif
    @endif
    @if($siteSettings['favicon'])
    <link rel="icon" type="image/png" href="{{ asset($siteSettings['favicon']) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    @stack('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh text-[var(--text-primary)] antialiased min-h-screen overflow-x-hidden transition-colors duration-300"
    x-data="{
        progress: 0,
        sections: [],
        activeSection: null,
        init() {
            this.calcProgress();
            window.addEventListener('scroll', () => this.calcProgress(), { passive: true });
            this.sections = document.getElementById('hero')
                ? ['hero','problem','how-it-works','pricing','resume','testimonials','cta'].filter(id => document.getElementById(id))
                : [];
            if (this.sections.length) {
                this.activeSection = this.sections[0];
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(e => { if (e.isIntersecting) this.activeSection = e.target.id; });
                }, { rootMargin: '-40% 0px -55% 0px' });
                this.sections.forEach(id => observer.observe(document.getElementById(id)));
            }
        },
        calcProgress() {
            const doc = document.documentElement;
            this.progress = doc.scrollHeight > window.innerHeight
                ? Math.min((window.scrollY) / (doc.scrollHeight - window.innerHeight) * 100, 100)
                : 0;
        },
        scrollTo(id) {
            const el = document.getElementById(id);
            if (!el) return;
            const nav = document.getElementById('navbar');
            const offset = nav ? nav.getBoundingClientRect().bottom + 16 : 96;
            window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
        },
        label(id) {
            return id.split('-').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
        }
    }">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[9999] focus:px-4 focus:py-2 focus:bg-orange-500 focus:text-white focus:rounded-lg focus:outline-none">Skip to main content</a>
    {{-- Scroll Progress Bar --}}
    <div class="fixed top-0 left-0 right-0 z-[60] h-0.5 bg-white/10">
        <div class="h-full bg-gradient-to-r from-orange-500 via-amber-500 to-orange-500 transition-all duration-150 ease-out" :style="`width: ${progress}%`"></div>
    </div>

    {{-- Section Nav Dots --}}
    <nav role="navigation" aria-label="Section navigation" x-show="sections.length" class="fixed right-4 top-1/2 -translate-y-1/2 z-50 hidden lg:flex flex-col gap-3">
        <template x-for="section in sections" :key="section">
            <button @click="scrollTo(section)" class="group relative flex items-center justify-center w-5 h-5">
                <span class="absolute w-3 h-3 rounded-full transition-all duration-300"
                    :class="activeSection === section
                        ? 'bg-orange-500 scale-100 shadow-[0_0_8px_rgba(249,115,22,0.5)]'
                        : 'bg-white/20 scale-75 group-hover:scale-100 group-hover:bg-white/40'">
                </span>
                <span class="absolute right-full mr-3 px-2 py-1 rounded-lg bg-gray-900/90 text-white text-xs whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none capitalize backdrop-blur-sm border border-white/10"
                    x-text="label(section)">
                </span>
            </button>
        </template>
    </nav>

    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute inset-0 bg-noise"></div>
        <div class="absolute top-0 left-0 w-[400px] h-[400px] bg-gradient-to-br from-orange-500/10 via-orange-400/5 to-transparent blur-[100px] animate-corner-glow dark:from-orange-500/5 dark:via-orange-400/3 dark:to-transparent"></div>
        <div class="absolute top-0 right-0 w-[350px] h-[350px] bg-gradient-to-bl from-amber-500/8 via-orange-400/5 to-transparent blur-[90px] animate-corner-glow-delay dark:from-orange-500/3 dark:via-orange-400/2 dark:to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-gradient-to-tr from-orange-600/8 via-orange-500/4 to-transparent blur-[80px] animate-corner-glow dark:from-orange-500/3 dark:via-orange-500/2 dark:to-transparent"></div>
        <div class="absolute bottom-0 right-0 w-[350px] h-[350px] bg-gradient-to-tl from-amber-600/8 via-orange-400/5 to-transparent blur-[90px] animate-corner-glow-delay dark:from-orange-500/3 dark:via-orange-400/2 dark:to-transparent"></div>
        <div class="dark:hidden absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
        <div class="absolute top-1/6 left-1/5 w-[600px] h-[600px] bg-gradient-to-br from-orange-500/8 via-amber-400/5 to-transparent rounded-full blur-[120px] animate-morph-slow animate-drift dark:from-orange-500/3 dark:via-amber-400/2 dark:to-transparent"></div>
        <div class="absolute bottom-1/5 right-1/6 w-[500px] h-[500px] bg-gradient-to-tl from-amber-500/6 via-orange-400/4 to-transparent rounded-full blur-[100px] animate-morph-slower animate-drift-reverse dark:from-orange-500/2 dark:via-orange-400/2 dark:to-transparent"></div>
        <div class="absolute top-1/3 right-1/4 w-[450px] h-[450px] bg-gradient-to-bl from-orange-400/5 via-amber-300/3 to-transparent rounded-full blur-[110px] animate-morph animate-drift dark:from-orange-500/2 dark:via-amber-300/1 dark:to-transparent"></div>
        <div class="absolute bottom-1/3 left-1/4 w-[400px] h-[400px] bg-gradient-to-tr from-amber-500/5 via-orange-400/3 to-transparent rounded-full blur-[90px] animate-morph-slow animate-drift-reverse dark:from-orange-500/2 dark:via-orange-400/1 dark:to-transparent"></div>
        <div class="absolute inset-0 opacity-[0.015] dark:opacity-[0.01] animate-grid" style="background-image: linear-gradient(rgba(255,255,255,0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.08) 1px, transparent 1px); background-size: 60px 60px;"></div>
        <div class="absolute top-[15%] left-[10%] w-1.5 h-1.5 bg-orange-400/30 rounded-full animate-particle dark:bg-orange-400/20"></div>
        <div class="absolute top-[25%] right-[20%] w-1 h-1 bg-amber-300/20 rounded-full animate-particle dark:bg-amber-300/15"></div>
        <div class="absolute top-[50%] left-[5%] w-2 h-2 bg-orange-500/15 rounded-full animate-particle dark:bg-orange-500/10"></div>
        <div class="absolute top-[70%] right-[15%] w-1.5 h-1.5 bg-orange-400/25 rounded-full animate-particle dark:bg-orange-400/15"></div>
        <div class="absolute top-[80%] left-[30%] w-1 h-1 bg-amber-400/20 rounded-full animate-particle dark:bg-amber-400/15"></div>
        <div class="absolute top-[40%] right-[8%] w-2 h-2 bg-orange-300/10 rounded-full animate-particle dark:bg-orange-300/10"></div>
        <div class="absolute top-[10%] right-[40%] w-1 h-1 bg-orange-400/20 rounded-full animate-particle dark:bg-orange-400/15"></div>
        <div class="absolute top-[90%] left-[60%] w-1.5 h-1.5 bg-amber-500/15 rounded-full animate-particle dark:bg-amber-500/10"></div>
        <div class="absolute top-[35%] left-[45%] w-2 h-2 bg-orange-400/10 rounded-full animate-particle dark:bg-orange-400/10"></div>
        <div class="absolute top-[60%] right-[35%] w-1 h-1 bg-amber-300/20 rounded-full animate-particle dark:bg-amber-300/15"></div>
        <div class="absolute top-[20%] left-[70%] w-1.5 h-1.5 bg-orange-500/15 rounded-full animate-particle dark:bg-orange-500/10"></div>
        <div class="absolute top-[85%] right-[50%] w-1 h-1 bg-orange-400/10 rounded-full animate-particle dark:bg-orange-400/10"></div>
        <div class="absolute top-[5%] left-[50%] w-2 h-2 bg-amber-400/10 rounded-full animate-particle dark:bg-amber-400/10"></div>
        <div class="absolute top-[45%] right-[60%] w-1.5 h-1.5 bg-orange-300/20 rounded-full animate-particle dark:bg-orange-300/15"></div>
        <div class="absolute top-[75%] left-[85%] w-1 h-1 bg-orange-400/15 rounded-full animate-particle dark:bg-orange-400/10"></div>
        <svg class="absolute w-0 h-0">
            <defs>
                <linearGradient id="orangeGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#f97316" stop-opacity="0"/>
                    <stop offset="50%" stop-color="#fb923c" stop-opacity="1"/>
                    <stop offset="100%" stop-color="#f97316" stop-opacity="0"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    @if(!empty($siteSettings['announcement_text']) && ($siteSettings['announcement_enabled'] ?? false))
    <div class="fixed top-0 left-0 right-0 z-[55] h-12 bg-gradient-to-r from-orange-600 via-amber-500 to-orange-600 overflow-hidden motion-reduce:overflow-visible shadow-lg shadow-orange-500/20">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,transparent_0%,rgba(255,255,255,0.08)_50%,transparent_100%)] pointer-events-none"></div>
        <div class="absolute inset-y-0 left-0 w-8 sm:w-12 bg-gradient-to-r from-orange-600 to-transparent z-10 pointer-events-none motion-reduce:hidden"></div>
        <div class="absolute inset-y-0 right-0 w-8 sm:w-12 bg-gradient-to-l from-orange-600 to-transparent z-10 pointer-events-none motion-reduce:hidden"></div>
        <div class="relative h-full motion-reduce:h-full">
            <div class="announcement-track flex w-max h-full items-center motion-reduce:w-auto motion-reduce:px-4">
                <span class="inline-flex items-center gap-2 text-white text-sm font-medium px-2 sm:px-3 whitespace-nowrap flex-shrink-0">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    <span>{{ $siteSettings['announcement_text'] }}</span>
                </span>
                <span class="inline-flex items-center gap-2 text-white text-sm font-medium px-2 sm:px-3 whitespace-nowrap flex-shrink-0 motion-reduce:!hidden" aria-hidden="true">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    <span>{{ $siteSettings['announcement_text'] }}</span>
                </span>
            </div>
        </div>
    </div>
    @endif

    <nav id="navbar" role="navigation" aria-label="Main navigation" 
        class="fixed z-50 transition-all duration-500 w-full"
        :class="scrolled && !open ? 'top-4 left-1/2 -translate-x-1/2 max-w-6xl px-4 sm:px-6' : 'top-0 left-0 right-0'"
        :style="`margin-top: {{ (!empty($siteSettings['announcement_text']) && ($siteSettings['announcement_enabled'] ?? false)) ? '48px' : '0px' }}`"
        x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = (window.scrollY > 50)">
        <div class="absolute inset-0 transition-all duration-500"
            :class="scrolled && !open ? (dark ? 'bg-[#050505]/80 backdrop-blur-xl border border-white/10 rounded-full shadow-2xl shadow-orange-500/10' : 'bg-white/90 backdrop-blur-xl border border-black/10 rounded-full shadow-2xl') : (dark ? 'bg-black/50 backdrop-blur-md border-b border-white/5' : 'bg-white/50 backdrop-blur-md border-b border-black/5')">
        </div>
        <div class="relative w-full mx-auto transition-all duration-500" :class="scrolled && !open ? 'px-4 lg:px-6' : 'max-w-7xl px-6 lg:px-8'">
            <div class="flex justify-between items-center transition-all duration-500"
                :class="scrolled && !open ? 'h-16' : 'h-20'">
                <a href="{{ route('home') }}"
                    class="logo-wrap flex items-center gap-3 group relative z-10">
                    <div class="relative">
                        <div
                            class="logo-glow absolute -inset-3 bg-orange-500/20 rounded-full blur-xl opacity-0">
                        </div>
                        @if($siteSettings['logo'])
                        <img src="{{ asset($siteSettings['logo']) }}" alt="{{ $siteSettings['name'] }}"
                            loading="lazy" class="h-8 w-auto object-contain group-hover:opacity-80 transition-opacity relative">
                        @else
                        <div
                            class="relative w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <span
                            class="text-xl font-bold bg-gradient-to-r from-orange-500 to-amber-500 bg-clip-text text-transparent">{{ $siteSettings['name'] }}</span>
                        @endif
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-1 relative z-10">
                    <a href="{{ route('home') }}"
                        class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('home') ? 'active-nav' : '' }}" {{ request()->routeIs('home') ? 'aria-current="page"' : '' }}>Home</a>
                    <a href="{{ route('showcase') }}"
                        class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('showcase') ? 'active-nav' : '' }}" {{ request()->routeIs('showcase') ? 'aria-current="page"' : '' }}>Showcase</a>
                    <a href="{{ route('pricing') }}"
                        class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('pricing') ? 'active-nav' : '' }}" {{ request()->routeIs('pricing') ? 'aria-current="page"' : '' }}>Pricing</a>
                    <a href="{{ route('how-it-works') }}"
                        class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('how-it-works') ? 'active-nav' : '' }}" {{ request()->routeIs('how-it-works') ? 'aria-current="page"' : '' }}>How It Works</a>
                    <a href="https://studio.nasdigital.uk/" target="_blank" rel="noopener noreferrer"
                        class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300">Services</a>
                    <a href="{{ route('blog.index') }}"
                        class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('blog.*') ? 'active-nav' : '' }}" {{ request()->routeIs('blog.*') ? 'aria-current="page"' : '' }}>Blog</a>
                    <a href="{{ route('contact') }}"
                        class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300 {{ request()->routeIs('contact') ? 'active-nav' : '' }}" {{ request()->routeIs('contact') ? 'aria-current="page"' : '' }}>Contact</a>
                </div>

                <div class="hidden md:flex items-center gap-1.5 relative z-10">
                    <button @click="dark = !dark; $el.querySelector('svg').classList.toggle('rotate-180')"
                        class="p-2 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-500 dark:text-white/40 hover:text-orange-500"
                        title="Toggle theme">
                        <svg class="w-5 h-5 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!dark" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                            <path x-show="dark" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </button>
                    @auth
                        <a href="{{ route('user.dashboard') }}"
                            class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-white/60 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300">Login</a>
                        <a href="{{ route('register') }}"
                            class="btn-primary text-sm px-6 py-2.5 nav-cta-glow">Get Started</a>
                    @endauth
                </div>

                <div class="flex items-center gap-1 md:hidden relative z-10">
                    <button @click="dark = !dark; $el.querySelector('svg').classList.toggle('rotate-180')"
                        class="p-2 rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition text-gray-500 dark:text-white/40 hover:text-orange-500"
                        title="Toggle theme">
                        <svg class="w-5 h-5 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!dark" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                            <path x-show="dark" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </button>
                    <button @click="open = !open"
                        class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition"
                        :class="{ 'bg-black/5 dark:bg-white/5': open }">
                        <div class="w-5 h-4 relative">
                            <span class="absolute left-0 top-0 w-full h-[2px] bg-gray-600 dark:bg-white rounded-full transition-all duration-300"
                                :class="open ? 'rotate-45 top-1/2 -translate-y-1/2' : ''"></span>
                            <span class="absolute left-0 top-1/2 -translate-y-[1px] w-full h-[2px] bg-gray-600 dark:bg-white rounded-full transition-all duration-300"
                                :class="open ? 'opacity-0 translate-x-2' : ''"></span>
                            <span class="absolute left-0 bottom-0 w-full h-[2px] bg-gray-600 dark:bg-white rounded-full transition-all duration-300"
                                :class="open ? '-rotate-45 top-1/2 -translate-y-1/2' : ''"></span>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="open" x-collapse.duration.300ms
            class="md:hidden border-t border-black/5 dark:border-white/5 bg-white/95 dark:bg-[#050505]/95 backdrop-blur-xl"
            @click.away="open = false">
            <div class="px-6 py-4 space-y-1 safe-bottom">
                <template x-for="(item, i) in [
                    {label:'Home',url:'{{ route('home') }}'},
                    {label:'Showcase',url:'{{ route('showcase') }}'},
                    {label:'Pricing',url:'{{ route('pricing') }}'},
                    {label:'How It Works',url:'{{ route('how-it-works') }}'},
                    {label:'Services',url:'https://studio.nasdigital.uk/'},
                    {label:'Blog',url:'{{ route('blog.index') }}'},
                    {label:'Contact',url:'{{ route('contact') }}'}
                ]" :key="i">
                    <a :href="item.url"
                        class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-all duration-300"
                        :style="`transition-delay: ${i * 40}ms`"
                        x-show="open"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-text="item.label"
                        @click="open = false; if(item.url.startsWith('http')) window.open(item.url,'_blank')">
                    </a>
                </template>
                <div class="divider my-3"></div>
                @auth
                    <a href="{{ route('user.dashboard') }}"
                        class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="block px-4 py-3 rounded-xl text-gray-700 dark:text-white/70 hover:text-orange-500 dark:hover:text-white hover:bg-black/5 dark:hover:bg-white/5 transition" @click="open = false">Login</a>
                    <a href="{{ route('register') }}"
                        class="block btn-primary text-center mt-3 nav-cta-glow" @click="open = false">Get Started</a>
                @endauth
            </div>
        </div>

    </nav>

    @php $announcementActive = !empty($siteSettings['announcement_text']) && ($siteSettings['announcement_enabled'] ?? false); @endphp
    <main id="main-content" class="relative z-10"
          style="padding-top: {{ $announcementActive ? '128px' : '80px' }};">
        @yield('content')
    </main>

    <footer class="relative z-10 border-t border-black/5 dark:border-white/5 mt-32">
        <div class="absolute inset-0 bg-white/60 dark:bg-[#050505]/60 backdrop-blur-sm"></div>
        <div class="absolute inset-0 bg-grid opacity-[0.015]" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M 60 0 L 0 0 0 60' fill='none' stroke='rgba(255,255,255,0.06)' stroke-width='0.5'/%3E%3C/svg%3E&quot;); background-size: 60px 60px;"></div>
        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-16 sm:py-20 safe-bottom">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 sm:gap-12">
                <div>
                    <div class="flex items-center gap-3 mb-5">
                        @if($siteSettings['logo'])
                        <img src="{{ asset($siteSettings['logo']) }}" alt="{{ $siteSettings['name'] }}" loading="lazy" class="h-8 w-auto object-contain">
                        @else
                        <div class="w-10 h-10 bg-orange-500 flex items-center justify-center rounded-xl">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="text-xl font-bold text-black dark:text-white">{{ $siteSettings['name'] }}</span>
                        @endif
                    </div>
                    <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed max-w-md mb-6">{{ $siteSettings['description'] }}</p>
                    @if(!empty($siteSettings['social']))
                    <div class="flex items-center gap-3">
                        @foreach($siteSettings['social'] as $platform => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 flex items-center justify-center glass rounded-xl hover:border-orange-400/30 hover:text-orange-500 hover:shadow-lg hover:shadow-orange-500/10 transition-all text-gray-400 dark:text-white/30">
                            @switch($platform)
                                @case('facebook')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                @break
                                @case('instagram')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                                @break
                                @case('linkedin')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                @break
                                @case('youtube')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                @break
                                @case('tiktok')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                                @break
                                @case('github')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                                @break
                                @case('twitter')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                @break
                            @endswitch
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>
                <div>
                    <h4 class="font-semibold mb-5 text-gray-700 dark:text-white/80 text-sm uppercase tracking-wider">Navigation</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>Home</a></li>
                        <li><a href="{{ route('showcase') }}" class="inline-flex items-center gap-2 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>Showcase</a></li>
                        <li><a href="{{ route('pricing') }}" class="inline-flex items-center gap-2 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Pricing</a></li>
                        <li><a href="{{ route('how-it-works') }}" class="inline-flex items-center gap-2 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>How It Works</a></li>
                        <li><a href="https://studio.nasdigital.uk/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>Services</a></li>
                        <li><a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>Blog</a></li>
                        <li><a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-5 text-gray-700 dark:text-white/80 text-sm uppercase tracking-wider">Support</h4>
                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="mailto:{{ $siteSettings['email'] }}" class="inline-flex items-center gap-2.5 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span>{{ $siteSettings['email'] }}</span>
                            </a>
                        </li>
                        @if(!empty($siteSettings['support_telegram']))
                        <li>
                            <a href="https://t.me/{{ ltrim($siteSettings['support_telegram'], '+') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.28-.02-.12.02-2.02 1.28-5.69 3.77-.54.37-1.03.55-1.47.54-.48-.01-1.41-.27-2.1-.5-.85-.28-1.52-.43-1.46-.9.03-.25.38-.5 1.04-.76 4.09-1.78 6.82-2.96 8.18-3.54 3.9-1.66 4.71-1.95 5.24-1.96.12 0 .37.03.54.17.14.12.18.28.2.45-.01.06.01.24 0 .38z"/></svg>
                                <span>Telegram</span>
                            </a>
                        </li>
                        @endif
                        @if(!empty($siteSettings['support_whatsapp']))
                        <li>
                            <a href="https://wa.me/{{ ltrim($siteSettings['support_whatsapp'], '+') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                <span>WhatsApp</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-5 text-gray-700 dark:text-white/80 text-sm uppercase tracking-wider">Legal</h4>
                    <ul class="space-y-3 text-sm mb-4">
                        <li><a href="{{ route('terms') }}" class="inline-flex items-center gap-2 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Terms of Service</a></li>
                        <li><a href="{{ route('privacy') }}" class="inline-flex items-center gap-2 text-gray-500 dark:text-white/40 hover:text-orange-500 transition-colors duration-300"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>Privacy Policy</a></li>
                    </ul>
                    <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">{{ $siteSettings['company_legal'] }}</p>
                </div>
            </div>
            <div class="divider mt-12 sm:mt-16 mb-8"></div>
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-center sm:text-left">
@php
    $f = $siteContent['footer'] ?? [];
@endphp
                <p class="text-gray-400 dark:text-white/30 text-sm">&copy; {{ date('Y') }} {{ $siteSettings['company_name'] }}. {{ $f['copyright_text'] ?? 'All rights reserved.' }}</p>
                <div class="flex items-center gap-4">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-400 dark:text-white/30 text-sm hover:text-orange-500 transition-colors duration-300 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Admin Panel
                            </a>
                        @endif
                    @endauth
                    <a href="{{ $f['crafted_by_url'] ?? 'https://prodo.top' }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 dark:text-white/30 text-sm hover:text-orange-500 transition-colors duration-300 flex items-center gap-1.5 group">
                        {{ $f['crafted_by_text'] ?? 'Crafted by' }}
                        <span class="font-semibold text-gray-600 dark:text-white/50 group-hover:text-orange-500 transition-colors">{{ $f['crafted_by_name'] ?? 'ProDo' }}</span>
                        <svg class="w-3.5 h-3.5 opacity-40 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    @guest
    <div x-data="{ visible: false }"
        x-init="window.addEventListener('scroll', () => {
            const y = window.scrollY;
            const nearBottom = y > document.documentElement.scrollHeight - window.innerHeight - 200;
            visible = y > 400 && !nearBottom;
        }, { passive: true })"
        x-show="visible"
        x-transition:enter="transition-all duration-500 ease-out"
        x-transition:enter-start="opacity-0 translate-y-12 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition-all duration-300 ease-in"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-12 scale-95"
        class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 lg:hidden"
        style="display: none;">
        <a href="{{ route('register') }}"
            class="flex items-center justify-center gap-2.5 px-6 py-3 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-semibold text-sm rounded-full shadow-[0_8px_32px_rgba(249,115,22,0.35)] hover:shadow-[0_8px_40px_rgba(249,115,22,0.45)] active:scale-95 transition-all duration-300 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Get Started
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
        </a>
    </div>
    @endguest

    <button x-data="{ visible: false }"
        x-init="window.addEventListener('scroll', () => visible = window.scrollY > 500)"
        x-show="visible"
        x-transition:enter="transition-all duration-300"
        x-transition:leave="transition-all duration-300"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed bottom-6 right-6 z-50 w-11 h-11 rounded-xl bg-orange-500 text-white shadow-lg shadow-orange-500/20 flex items-center justify-center hover:bg-orange-600 hover:shadow-xl hover:shadow-orange-500/30 active:scale-90 transition-all"
        style="display: none;">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
    </button>

    <script nonce="{{ $cspNonce ?? '' }}">
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

@extends('layouts.frontend')

@section('title', 'Pricing - ' . config('app.name'))
@section('meta_description', 'Choose your plan. NasHub Subdomain or Custom Domain. Professional portfolios made simple.')

@section('content')
<section class="pt-20 pb-24 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        @if($hero?->background_image)
        <img src="{{ asset('storage/' . $hero->background_image) }}" alt="" loading="lazy" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/60"></div>
        @else
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
        @endif
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="text-center animate-slide-up">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Pricing</p>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 tracking-tight">
                @if($hero?->title)
                    {{ $hero->title }}
                @else
                    Simple, <span class="text-gradient">Transparent</span> Pricing
                @endif
            </h1>
            <p class="text-xl text-gray-500 dark:text-white/40 max-w-2xl mx-auto">{{ $hero?->subtitle ?? 'Choose the plan that fits your needs. No hidden fees, cancel anytime.' }}</p>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-16">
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

    <div class="max-w-4xl mx-auto mb-24" x-data="{ activePlan: 'subdomain' }">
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
            {{-- Option 1: NasHub Subdomain (Main product) --}}
            <div x-show="activePlan === 'subdomain'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="glass-strong rounded-3xl overflow-hidden border-orange-500/30 relative" data-reveal="pop">
                <div class="relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/[0.07] to-transparent"></div>
                    <div class="absolute top-0 right-0 px-4 py-1.5 bg-orange-500 text-white text-[0.65rem] sm:text-xs font-bold uppercase tracking-wider rounded-bl-xl z-10">Popular</div>
                    <div class="p-6 sm:p-8 relative z-[1]">
                        <div class="mb-6">
                            <div class="flex items-center gap-2.5 mb-3">
                                <div class="w-8 h-8 rounded-lg bg-orange-500/15 border border-orange-500/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                </div>
                                <span class="text-xs font-semibold text-orange-400 uppercase tracking-widest">Best Value</span>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold mb-1.5">NasHub Subdomain</h2>
                            <p class="text-sm text-gray-500 dark:text-white/40">Get your portfolio live on your own NasHub link</p>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <div class="glass rounded-xl p-3.5 text-center border border-orange-500/10">
                                <p class="text-[0.6rem] uppercase tracking-wider text-gray-400 dark:text-white/30 font-semibold mb-1">Setup</p>
                                <p class="text-xl sm:text-2xl font-bold text-white">£{{ number_format($pricing['subdomain']['setup_fee'] / 100) }}</p>
                                <p class="text-[0.6rem] text-gray-400 dark:text-white/30">one-time</p>
                            </div>
                            <div class="glass rounded-xl p-3.5 text-center border border-green-500/10">
                                <p class="text-[0.6rem] uppercase tracking-wider text-gray-400 dark:text-white/30 font-semibold mb-1">Maintenance</p>
                                <p class="text-xl sm:text-2xl font-bold text-green-400">£{{ number_format($pricing['subdomain']['maintenance_fee'] / 100) }}<span class="text-sm font-medium text-white/40">/yr</span></p>
                                <p class="text-[0.6rem] text-green-400/70">after {{ $pricing['subdomain']['free_months'] }} months free</p>
                            </div>
                        </div>

                        <div class="glass rounded-xl p-3.5 mb-6 border border-green-500/10">
                            <div class="flex items-center justify-center gap-1.5 text-sm">
                                <span class="text-white/50">Just</span>
                                <span class="font-bold text-white text-lg">£{{ number_format($pricing['subdomain']['per_month_equivalent'] / 100) }}</span>
                                <span class="text-white/50">/month</span>
                            </div>
                        </div>

                        <div class="mb-6 p-3.5 glass rounded-xl border border-orange-500/10">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span class="text-sm text-orange-400 font-medium">Includes <strong>{{ $pricing['subdomain']['free_months'] }} months free</strong> hosting & maintenance</span>
                            </div>
                        </div>

                        <div class="space-y-2.5 mb-7">
                            <h3 class="text-[0.65rem] font-bold text-white/50 uppercase tracking-widest mb-3">What's included</h3>
                            @foreach(['Professional portfolio creation', 'Personalised design', 'Portfolio setup & publishing', 'Live at yourname.nashub.uk', '3 months free hosting & maintenance', '1 free update every month'] as $item)
                            <div class="flex items-center gap-2.5 text-sm text-gray-600 dark:text-white/60">
                                <svg class="w-3.5 h-3.5 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
                                {{ $item }}
                            </div>
                            @endforeach
                        </div>

                        <a href="{{ route('register', ['plan' => 'subdomain']) }}" class="block w-full text-center text-base sm:text-lg font-bold py-3.5 sm:py-4 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white transition-all duration-300 shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40">Get Started — £{{ number_format($pricing['subdomain']['setup_fee'] / 100) }}</a>
                    </div>
                </div>
            </div>

            {{-- Option 2: Custom Domain --}}
            <div x-show="activePlan === 'custom'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="glass-strong rounded-3xl overflow-hidden border border-white/5 relative" style="display: none;" x-cloak>
                <div class="p-6 sm:p-8">
                    <div class="mb-6">
                        <div class="flex items-center gap-2.5 mb-3">
                            <div class="w-8 h-8 rounded-lg bg-orange-500/15 border border-orange-500/20 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="text-xs font-semibold text-orange-400 uppercase tracking-widest">Upgrade</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold mb-1.5">Custom Domain</h2>
                        <p class="text-sm text-gray-500 dark:text-white/40">Use your own domain — <span class="text-white/70 font-mono">yourname.com</span></p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 mb-6">
                        <div class="flex-1 glass rounded-xl p-4 text-center border border-orange-500/10">
                            <p class="text-[0.6rem] uppercase tracking-wider text-gray-400 dark:text-white/30 font-semibold mb-1.5">Setup Fee</p>
                            <p class="text-2xl sm:text-3xl font-bold text-white">£{{ number_format($pricing['custom_domain']['setup_fee'] / 100) }}</p>
                            <p class="text-[0.6rem] text-gray-400 dark:text-white/30 mt-0.5">one-time payment</p>
                        </div>
                        <div class="flex-1 glass rounded-xl p-4 text-center border border-green-500/10">
                            <p class="text-[0.6rem] uppercase tracking-wider text-gray-400 dark:text-white/30 font-semibold mb-1.5">Maintenance</p>
                            <p class="text-2xl sm:text-3xl font-bold text-green-400">£{{ number_format($pricing['custom_domain']['maintenance_fee'] / 100) }}<span class="text-sm font-medium text-white/40">/mo</span></p>
                            <p class="text-[0.6rem] text-green-400/70 mt-0.5">after {{ $pricing['custom_domain']['free_months'] }} months free</p>
                        </div>
                    </div>

                    <div class="glass rounded-xl p-3.5 mb-6 border border-green-500/10">
                        <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-sm">
                            <span class="text-white/50">Annual plan:</span>
                            <span class="font-bold text-white text-base">£{{ number_format($pricing['custom_domain']['maintenance_fee_yearly'] / 100) }}</span>
                            <span class="line-through text-white/20">£{{ number_format($pricing['custom_domain']['maintenance_fee_yearly_normal'] / 100) }}</span>
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-green-400 bg-green-500/10 px-2.5 py-0.5 rounded-full">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path d="M12 4v16m8-8H4"/></svg>
                                Save £{{ number_format(($pricing['custom_domain']['maintenance_fee_yearly_normal'] - $pricing['custom_domain']['maintenance_fee_yearly']) / 100) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mb-7">
                        @foreach(['Professional portfolio creation', 'Domain connection & setup', 'Personalised design', '3 months free hosting', '1 free update / month', 'Domain management'] as $item)
                        <div class="flex items-center gap-2.5 text-sm text-gray-600 dark:text-white/60">
                            <svg class="w-3.5 h-3.5 text-orange-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
                            {{ $item }}
                        </div>
                        @endforeach
                    </div>

                    <a href="{{ route('register', ['plan' => 'custom_domain']) }}" class="block w-full text-center text-base sm:text-lg font-bold py-3.5 sm:py-4 rounded-xl bg-white/10 hover:bg-white/15 text-white transition-all duration-300 border border-white/10 hover:border-white/20">Get Started — £{{ number_format($pricing['custom_domain']['setup_fee'] / 100) }}</a>
                </div>
            </div>

            {{-- Option 3: Custom Website Request --}}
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
                                <label for="ws-name" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Your Name *</label>
                                <input type="text" name="name" id="ws-name" required value="{{ old('name') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="John Smith">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="ws-email" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Email Address *</label>
                                <input type="email" name="email" id="ws-email" required value="{{ old('email') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="you@email.com">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="ws-whatsapp" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">WhatsApp Number</label>
                                <input type="text" name="whatsapp" id="ws-whatsapp" value="{{ old('whatsapp') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="+44 7XXX XXX XXX">
                                @error('whatsapp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="ws-telegram" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Telegram Handle</label>
                                <input type="text" name="telegram" id="ws-telegram" value="{{ old('telegram') }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="@username">
                                @error('telegram') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        @error('contact') <p class="text-red-500 text-xs -mt-3">{{ $message }}</p> @enderror
                        <p class="text-xs text-gray-400 dark:text-white/30 -mt-3">Please provide at least a WhatsApp or Telegram contact.</p>

                        <div>
                            <label for="ws-type" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">What kind of website do you need? *</label>
                            <select name="website_type" id="ws-type" required class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500">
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
                            <label for="ws-description" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Tell us about your website *</label>
                            <textarea name="description" id="ws-description" rows="5" required class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Describe what you need — pages, features, style, anything that helps us understand your vision...">{{ old('description') }}</textarea>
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
        <div class="max-w-5xl mx-auto mb-24">
            <div class="relative flex items-center gap-4 mb-10">
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-orange-500/20 to-transparent"></div>
                <span class="text-sm font-semibold text-orange-400 uppercase tracking-widest whitespace-nowrap">Optional Add-ons</span>
                <div class="flex-1 h-px bg-gradient-to-r from-transparent via-orange-500/20 to-transparent"></div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($addons as $addon)
                <div class="glass-strong rounded-2xl overflow-hidden border border-white/5 hover:border-orange-500/20 transition-all duration-300 flex flex-col" data-reveal="fade" data-reveal-delay="{{ $loop->index * 100 }}">
                    @if($addon->image)
                    <div class="aspect-[4/5] overflow-hidden">
                        <img src="{{ asset('storage/' . $addon->image) }}" alt="{{ $addon->name }}" loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                    @else
                    <div class="aspect-[4/5] bg-gradient-to-br from-orange-500/10 to-amber-500/5 flex items-center justify-center">
                        <div class="w-14 h-14 rounded-2xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center">
                            <svg class="w-7 h-7 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    </div>
                    @endif
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="text-lg font-semibold">{{ $addon->name }}</h3>
                            @if($addon->is_free)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400 flex-shrink-0">Free</span>
                            @elseif($addon->has_active_offer)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-500/15 text-purple-400 flex-shrink-0">Sale</span>
                            @endif
                        </div>
                        @if($addon->description)
                        <p class="text-sm text-gray-500 dark:text-white/40 leading-relaxed mb-4 flex-1">{{ $addon->description }}</p>
                        @endif
                        <div class="flex items-center gap-2 pt-4 border-t border-white/5">
                            @if($addon->is_free)
                                <span class="text-lg font-bold text-emerald-400">Free</span>
                            @elseif($addon->has_active_offer)
                                <span class="text-lg font-bold text-purple-400">{{ $addon->formatted_effective_price }}</span>
                                <span class="text-sm text-gray-500 line-through">{{ $addon->formatted_price }}</span>
                            @else
                                <span class="text-lg font-bold">{{ $addon->formatted_price }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <p class="text-center text-sm text-gray-500 dark:text-white/40 mt-8 sm:max-w-2xl mx-auto">
                Available as optional add-ons during package purchase or after your package is activated.
            </p>
        </div>
        @endif

        {{-- Examples of Updates --}}
        <div class="max-w-3xl mx-auto mb-24" data-reveal="fade">
            <div class="glass-card p-8 text-center">
                <h3 class="text-xl font-bold mb-6">Examples of Updates</h3>
                <p class="text-gray-500 dark:text-white/40 mb-6">Your plan includes 1 free update every month. Here is what you can update:</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach(['Change job title', 'Add a new skill', 'Update social links', 'Upload a new CV'] as $example)
                    <div class="p-4 glass rounded-xl">
                        <svg class="w-6 h-6 text-orange-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        <p class="text-sm font-medium text-gray-700 dark:text-white/80">{{ $example }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- FAQ --}}
        <div class="mb-12" x-data="{ activeTab: 'pricing' }">
            <div class="text-center mb-12 animate-slide-up">
                <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">FAQ</p>
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight">Frequently asked <span class="text-orange-400">questions</span></h2>
            </div>

            <div class="max-w-3xl mx-auto space-y-3">
                @php
                $sub = $pricing['subdomain'];
                $cust = $pricing['custom_domain'];
                $faqs = [
                    ['q' => 'What is the difference between the plans?', 'a' => "The Subdomain plan gives you a URL like yourname.nashub.uk with a £" . number_format($sub['setup_fee'] / 100) . " setup fee and £" . number_format($sub['maintenance_fee'] / 100) . "/year maintenance (just £" . number_format($sub['per_month_equivalent'] / 100) . "/month). The Custom Domain plan lets you use your own domain (e.g., yourname.com) with a £" . number_format($cust['setup_fee'] / 100) . " setup fee and £" . number_format($cust['maintenance_fee'] / 100) . "/month or £" . number_format($cust['maintenance_fee_yearly'] / 100) . "/year maintenance. Both plans include " . $sub['free_months'] . " months of free hosting and maintenance."],
                    ['q' => 'Can I switch plans later?', 'a' => 'Yes. You can upgrade from a subdomain to a custom domain at any time. Contact our support team to arrange the switch.'],
                    ['q' => 'How do updates work?', 'a' => "Every plan includes " . $pricing['updates']['free_per_month'] . " free update per month. This can be a text change, adding a skill, or updating a link. If you need more than " . $pricing['updates']['free_per_month'] . " update in a month, additional updates cost £" . number_format($pricing['updates']['additional_cost'] / 100) . " each. Your first " . $sub['free_months'] . " months of hosting are completely free after paying the one-time setup fee."],
                    ['q' => 'Do I need to buy the domain separately?', 'a' => 'For the Custom Domain plan, you need to own the domain. We will help you connect it. If you do not have a domain yet, we can guide you on where to purchase one.'],
                ];
                @endphp
                @foreach($faqs as $faq)
                <div class="glass-strong rounded-2xl border border-white/5 overflow-hidden" x-data="{ open: false }">
                    <button @click="open = !open" class="flex justify-between items-center w-full p-5 text-left hover:bg-white/[0.02] transition-colors">
                        <span class="font-medium text-gray-700 dark:text-white/90 pr-4">{{ $faq['q'] }}</span>
                        <div class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-orange-400 transition-transform duration-300" :class="{ 'rotate-45': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                    </button>
                    <div x-show="open" x-collapse>
                        <div class="px-5 pb-5">
                            <div class="h-px bg-white/5 mb-4"></div>
                            <p class="text-gray-500 dark:text-white/40 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- CTA --}}
        <div class="text-center animate-slide-up">
            <div class="glass-strong rounded-3xl p-8 sm:p-12 max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">Ready to get started?</h2>
                <p class="text-lg text-gray-500 dark:text-white/40 mb-8">Your professional portfolio is just a few clicks away.</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('register') }}" class="btn-primary px-8 py-3">Create Your Portfolio</a>
                    <a href="{{ route('contact') }}" class="btn-secondary px-8 py-3">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

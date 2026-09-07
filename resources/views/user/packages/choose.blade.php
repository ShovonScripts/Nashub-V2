@extends('layouts.user')

@section('page_title', 'My Plan')

@section('content')
<div class="max-w-4xl mx-auto space-y-8" x-data="{
    domainType: '{{ $profile?->domain_type ?? 'subdomain' }}',
    maintenanceChoice: 'monthly',
    selectedAddons: [],
    addonPrices: @js($addonPrices),
    ownedAddonIds: @js($ownedAddonIds),
    couponCode: '',
    couponApplied: null,
    couponError: '',
    couponLoading: false,
    slug: '{{ old('slug', $profile->slug ?? '') }}',
    slugChecking: false,
    slugAvailable: null,
    customDomain: '{{ old('custom_domain', $profile->custom_domain ?? '') }}',
    submitting: false,

    get setupFee() {
        return this.domainType === 'custom_domain' ? {{ $formatted['custom_setup_pence'] }} : {{ $formatted['sub_setup_pence'] }};
    },
    get addonTotal() {
        return this.selectedAddons.reduce((sum, id) => sum + (this.addonPrices[id] || 0), 0);
    },
    get totalPrice() {
        return this.setupFee + this.addonTotal;
    },
    get discountedTotal() {
        if (!this.couponApplied) return this.totalPrice;
        const discount = Math.round(this.totalPrice * this.couponApplied.discount_percent / 100);
        return Math.max(0, this.totalPrice - discount);
    },
    get discountAmount() {
        if (!this.couponApplied) return 0;
        return Math.round(this.totalPrice * this.couponApplied.discount_percent / 100);
    },
    get customDomainValid() {
        if (!this.customDomain) return true;
        return /^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)*\.[a-z]{2,}$/i.test(this.customDomain);
    },
    init() {
        this.$watch('slug', () => {
            if (!this.slug || this.domainType !== 'subdomain') { this.slugAvailable = null; return; }
            this.slugChecking = true;
            this.slugAvailable = null;
            clearTimeout(this._slugTimer);
            this._slugTimer = setTimeout(() => {
                fetch('{{ route('user.packages.check-slug') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ slug: this.slug })
                })
                .then(r => r.json())
                .then(d => { this.slugAvailable = d.available; })
                .catch(() => { this.slugAvailable = null; })
                .finally(() => { this.slugChecking = false; });
            }, 400);
        });
    },
    applyCoupon() {
        if (!this.couponCode.trim()) return;
        this.couponLoading = true;
        this.couponError = '';
        fetch('{{ route('user.coupons.validate') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ code: this.couponCode, type: 'setup_fee', amount: this.totalPrice, plan: this.domainType })
        })
        .then(r => r.json())
        .then(d => {
            if (d.valid) { this.couponApplied = d.coupon; this.couponError = ''; }
            else { this.couponApplied = null; this.couponError = d.message; }
        })
        .catch(() => { this.couponApplied = null; this.couponError = 'Failed to validate coupon.'; })
        .finally(() => { this.couponLoading = false; });
    },
    removeCoupon() {
        this.couponCode = '';
        this.couponApplied = null;
        this.couponError = '';
    },
}">
    {{-- Progress Steps --}}
    <div class="glass-card p-4 sm:p-6 animate-scale-in">
        <div class="flex items-center justify-between max-w-2xl mx-auto">
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold text-sm">1</div>
                <p class="text-xs mt-2 font-medium text-orange-500">Choose Plan</p>
            </div>
            <div class="flex-1 h-px mx-3 bg-orange-500/30"></div>
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-gray-400 font-bold text-sm">2</div>
                <p class="text-xs mt-2 text-gray-500 dark:text-white/40">Payment</p>
            </div>
            <div class="flex-1 h-px mx-3 bg-white/10"></div>
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-gray-400 font-bold text-sm">3</div>
                <p class="text-xs mt-2 text-gray-500 dark:text-white/40">Portfolio Setup</p>
            </div>
        </div>
    </div>

    {{-- Current Plan Card --}}
    @if($currentPlan)
    <div class="glass-card p-5 sm:p-8 animate-scale-in">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium">Current Plan</p>
                <h2 class="text-xl sm:text-2xl font-bold mt-1">
                    @if($currentPlan['type'] === 'subdomain')
                        <span class="text-orange-400">NasHub Subdomain</span>
                    @else
                        <span class="text-orange-400">Custom Domain</span>
                    @endif
                </h2>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400">Active</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-gray-500 dark:text-white/40">Portfolio URL</p>
                <p class="font-medium truncate">{{ $currentPlan['url'] ?? '—' }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-white/40">Domain</p>
                <p class="font-medium truncate">{{ $currentPlan['domain'] ?? '—' }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-white/40">Setup Fee</p>
                <p class="font-medium">£{{ number_format(($currentPlan['pricing']['setup_fee'] ?? 0) / 100, 2) }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-white/40">Maintenance</p>
                <p class="font-medium">
                    @if(($currentPlan['pricing']['maintenance_period'] ?? 'year') === 'year')
                        £{{ number_format(($currentPlan['pricing']['maintenance_fee'] ?? 0) / 100, 2) }}/year
                        @if(isset($currentPlan['pricing']['per_month_equivalent']))
                            <span class="text-xs text-green-400">(£1/month)</span>
                        @endif
                    @else
                        £{{ number_format(($currentPlan['pricing']['maintenance_fee'] ?? 0) / 100, 2) }}/month
                        @if(isset($currentPlan['pricing']['maintenance_fee_yearly']))
                            <span class="text-xs text-green-400">or £{{ number_format($currentPlan['pricing']['maintenance_fee_yearly'] / 100, 2) }}/year</span>
                        @endif
                    @endif
                </p>
            </div>
            @if($nextPayment)
            <div>
                <p class="text-gray-500 dark:text-white/40">Next Payment Due</p>
                <p class="font-medium">{{ $nextPayment->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-gray-500 dark:text-white/40">Amount</p>
                <p class="font-medium">£{{ number_format(($nextPaymentAmount ?? 0) / 100, 2) }}</p>
            </div>
            @endif
        </div>
        <div class="mt-6 pt-4 border-t border-gray-200 dark:border-white/10">
            <a href="{{ route('user.payments.index') }}" class="btn-primary text-sm px-4 py-2 inline-block">View Payments</a>
        </div>
    </div>
    @endif

    {{-- Page Header --}}
    <div class="text-center animate-scale-in">
        <h1 class="text-2xl sm:text-3xl font-bold">{{ $currentPlan ? 'Change Your Plan' : 'Choose Your Domain' }}</h1>
        <p class="text-gray-500 dark:text-white/50 text-sm mt-2 max-w-xl mx-auto">
            {{ $currentPlan ? 'Select a different plan below. Your new plan will take effect after your current billing period.' : 'Pick how you want your portfolio to appear online. Both options include 3 months of free hosting.' }}
        </p>
    </div>

    {{-- Packages Guide --}}
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <x-user.guide title="Guide" id="packages">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-user.guide-panel title="Choosing Your Domain" color="blue">
                    Your domain is your portfolio's web address. Pick how you want your portfolio to appear online. Both options include professional setup and 3 months of free hosting.
                </x-user.guide-panel>
                <x-user.guide-panel title="Subdomain vs Custom Domain" color="green">
                    <strong>Subdomain</strong> (yourname.nashub.uk): Free to set up, maintenance after 3 months.<br>
                    <strong>Custom Domain</strong> (yourname.com): You own the domain, monthly or yearly maintenance.<br><br>
                    Both include: Professional setup, hosting, and 1 free update per month.
                </x-user.guide-panel>
            </div>
            <x-user.guide-panel title="Before You Choose" color="gray">
                • Subdomain is great for getting started quickly and costs less<br>
                • Custom domain is better for professional branding and SEO<br>
                • You can always upgrade from subdomain to custom domain later<br>
                • Domain cost is passed on at the same price we pay — no markup
            </x-user.guide-panel>
        </x-user.guide>
    </div>

    {{-- Plan Selection Form --}}
    <form action="{{ route('user.packages.store', [], false) }}" method="POST" class="space-y-6" @submit="submitting = true">
        @csrf

        {{-- Option A: NasHub Subdomain --}}
        <div class="relative">
            <label class="relative block glass rounded-3xl border-2 cursor-pointer transition-all duration-200 overflow-hidden" :class="domainType === 'subdomain' ? 'border-orange-500 ring-2 ring-orange-500/20' : 'border-transparent hover:border-white/20'">
                <input type="radio" name="domain_type" value="subdomain" x-model="domainType" class="sr-only">
                <div class="p-6 sm:p-8">
                    {{-- Header --}}
                    <div class="flex items-start justify-between mb-5">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            </div>
                            <div>
                                <span class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Option A — NasHub Subdomain</span>
                                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Your portfolio at <strong class="text-orange-400">yourname.nashub.uk</strong></p>
                            </div>
                        </div>
                        <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center flex-shrink-0" :class="domainType === 'subdomain' ? 'border-orange-500' : 'border-gray-400'">
                            <div class="w-3.5 h-3.5 rounded-full" :class="domainType === 'subdomain' ? 'bg-orange-500' : ''"></div>
                        </div>
                    </div>

                    {{-- Pricing Breakdown --}}
                    <div class="grid sm:grid-cols-2 gap-4 mb-5">
                        <div class="glass rounded-2xl p-4 bg-orange-500/5 border border-orange-500/10">
                            <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium mb-1">Setup Fee</p>
                            <p class="text-3xl font-bold text-orange-400">£{{ $formatted['sub_setup'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-white/50 mt-1">One-time payment</p>
                            <div class="mt-2 flex items-center gap-1.5 text-xs bg-green-500/10 text-green-400 px-3 py-1.5 rounded-full w-fit">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Includes 3 months free hosting
                            </div>
                        </div>
                        <div class="glass rounded-2xl p-4">
                            <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium mb-1">Maintenance <span class="text-green-400 font-medium normal-case">(after 3 months)</span></p>
                            <p class="text-3xl font-bold text-gray-800 dark:text-white">£{{ $formatted['sub_maint'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-white/50 mt-1">Per year</p>
                            <div class="mt-2 flex items-center gap-1.5 text-xs bg-blue-500/10 text-blue-400 px-3 py-1.5 rounded-full w-fit">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                That's just £{{ $formatted['sub_per_month'] }} per month
                            </div>
                        </div>
                    </div>

                    {{-- What's Included --}}
                    <div class="grid sm:grid-cols-2 gap-3 text-sm">
                        <ul class="space-y-2">
                            <p class="text-xs font-semibold text-gray-700 dark:text-white/70 uppercase tracking-wider mb-2">Setup Includes</p>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Professional portfolio creation
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Personalised design
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Portfolio publishing
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span class="text-green-400 font-medium">3 months free hosting</span>
                            </li>
                        </ul>
                        <ul class="space-y-2">
                            <p class="text-xs font-semibold text-gray-700 dark:text-white/70 uppercase tracking-wider mb-2">Ongoing Benefits</p>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Portfolio hosting & security
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                1 free update per month
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Just <strong>£1/month</strong> after 3 months free
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Cancel anytime
                            </li>
                        </ul>
                    </div>
                </div>
            </label>

            {{-- Subdomain slug input --}}
            <div x-show="domainType === 'subdomain'" x-transition:enter="transition-all duration-300 ease-out" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mt-4 ml-6 sm:ml-12">
                <div class="glass rounded-2xl p-5 border border-orange-500/10">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-3">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Choose Your Subdomain Name
                        </span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-[auto_1fr_auto] glass-input rounded-xl overflow-hidden">
                        <span class="px-3 sm:px-4 py-3 bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-white/40 text-xs sm:text-sm sm:border-r border-gray-200 dark:border-white/5 font-mono">https://</span>
                        <input type="text" name="slug" x-model="slug" class="w-full px-3 sm:px-4 py-3 bg-transparent text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30 focus:outline-none text-sm sm:text-base" placeholder="yourname">
                        <span class="px-3 sm:px-4 py-3 bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-white/40 text-xs sm:text-sm sm:border-l border-gray-200 dark:border-white/5 font-mono">.nashub.uk</span>
                    </div>
                    <div class="mt-2 flex items-center gap-2">
                        <template x-if="slug && slugChecking">
                            <span class="text-xs text-gray-400 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Checking availability...
                            </span>
                        </template>
                        <template x-if="slug && !slugChecking && slugAvailable === true">
                            <span class="text-xs text-green-400 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span x-text="slug + '.nashub.uk'"></span> is available!
                            </span>
                        </template>
                        <template x-if="slug && !slugChecking && slugAvailable === false">
                            <span class="text-xs text-red-400 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Already taken. Try a different name.
                            </span>
                        </template>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-white/30 mt-2 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Use only lowercase letters, numbers, and hyphens. Example: <code class="px-1.5 py-0.5 bg-white/5 rounded text-orange-400">john-doe</code> becomes <code class="px-1.5 py-0.5 bg-white/5 rounded text-orange-400">john-doe.nashub.uk</code>
                    </p>
                </div>
            </div>
        </div>

        {{-- Divider --}}
        <div class="relative flex items-center gap-3 py-2">
            <div class="flex-1 h-px bg-white/10"></div>
            <span class="text-xs text-gray-500 dark:text-white/40 font-medium uppercase tracking-wider">or</span>
            <div class="flex-1 h-px bg-white/10"></div>
        </div>

        {{-- Option B: Custom Domain --}}
        <div class="relative">
            <label class="relative block glass rounded-3xl border-2 cursor-pointer transition-all duration-200 overflow-hidden" :class="domainType === 'custom_domain' ? 'border-orange-500 ring-2 ring-orange-500/20' : 'border-transparent hover:border-white/20'">
                <input type="radio" name="domain_type" value="custom_domain" x-model="domainType" class="sr-only">
                <div class="p-6 sm:p-8">
                    {{-- Header --}}
                    <div class="flex items-start justify-between mb-5">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            </div>
                            <div>
                                <span class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Option B — Custom Domain</span>
                                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Use your own domain like <strong class="text-orange-400">yourname.com</strong></p>
                            </div>
                        </div>
                        <div class="w-6 h-6 rounded-full border-2 flex items-center justify-center flex-shrink-0" :class="domainType === 'custom_domain' ? 'border-orange-500' : 'border-gray-400'">
                            <div class="w-3.5 h-3.5 rounded-full" :class="domainType === 'custom_domain' ? 'bg-orange-500' : ''"></div>
                        </div>
                    </div>

                    {{-- Pricing Breakdown --}}
                    <div class="grid sm:grid-cols-3 gap-4 mb-5">
                        <div class="glass rounded-2xl p-4 bg-orange-500/5 border border-orange-500/10">
                            <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium mb-1">Setup Fee</p>
                            <p class="text-3xl font-bold text-orange-400">£{{ $formatted['custom_setup'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-white/50 mt-1">One-time payment</p>
                            <div class="mt-2 flex items-center gap-1.5 text-xs bg-green-500/10 text-green-400 px-3 py-1.5 rounded-full w-fit">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Includes 3 months free
                            </div>
                        </div>
                        <div class="glass rounded-2xl p-4">
                            <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium mb-1">Monthly <span class="text-green-400 font-medium normal-case">(after 3 months)</span></p>
                            <p class="text-3xl font-bold text-gray-800 dark:text-white">£{{ $formatted['custom_maint_monthly'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-white/50 mt-1">Per month — flexible</p>
                        </div>
                        <div class="glass rounded-2xl p-4 bg-blue-500/5 border border-blue-500/10">
                            <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium mb-1">Yearly <span class="text-blue-400 font-medium normal-case">(best value)</span></p>
                            <p class="text-3xl font-bold text-blue-400">£{{ $formatted['custom_maint_yearly'] }}</p>
                            <p class="text-xs mt-1">
                                <span class="line-through text-gray-400 dark:text-white/30">£{{ $formatted['custom_maint_yearly_normal'] }}</span>
                                <span class="text-green-400 font-medium ml-1">Save £{{ $formatted['custom_yearly_save'] }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- What's Included --}}
                    <div class="grid sm:grid-cols-2 gap-3 text-sm">
                        <ul class="space-y-2">
                            <p class="text-xs font-semibold text-gray-700 dark:text-white/70 uppercase tracking-wider mb-2">Setup Includes</p>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Professional portfolio creation
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Domain connection & setup
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Personalised design
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span class="text-green-400 font-medium">3 months free hosting</span>
                            </li>
                        </ul>
                        <ul class="space-y-2">
                            <p class="text-xs font-semibold text-gray-700 dark:text-white/70 uppercase tracking-wider mb-2">Ongoing Benefits</p>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Portfolio hosting & security
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Domain management support
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                1 free update per month
                            </li>
                            <li class="flex items-center gap-2 text-gray-600 dark:text-white/60">
                                <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                £{{ $formatted['custom_maint_monthly'] }}/month or <strong>£{{ $formatted['custom_maint_yearly'] }}/year</strong> <span class="text-green-400">(save £{{ $formatted['custom_yearly_save'] }})</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </label>

            {{-- Custom domain input + instructions --}}
            <div x-show="domainType === 'custom_domain'" x-transition:enter="transition-all duration-300 ease-out" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mt-4 ml-6 sm:ml-12">
                <div class="glass rounded-2xl p-5 border border-orange-500/10 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-3">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                Enter Your Domain Name
                            </span>
                        </label>
                        <div class="flex items-center glass-input rounded-xl overflow-hidden" :class="customDomain && !customDomainValid ? 'border-red-500' : ''">
                            <span class="px-3 sm:px-4 py-3 bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-white/40 text-xs sm:text-sm border-r border-gray-200 dark:border-white/5 font-mono">https://</span>
                            <input type="text" name="custom_domain" x-model="customDomain" class="flex-1 px-3 sm:px-4 py-3 bg-transparent text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30 focus:outline-none text-sm sm:text-base" placeholder="yourname.com">
                        </div>
                        <template x-if="customDomain && !customDomainValid">
                            <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Enter a valid domain name (e.g. yourname.com)
                            </p>
                        </template>
                    </div>

                    <div class="glass bg-blue-500/10 border border-blue-500/20 p-4 rounded-2xl">
                        <div class="flex gap-3">
                            <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div class="text-sm">
                                <p class="font-medium text-blue-700 dark:text-blue-300 mb-2">About Domain Names</p>
                                <p class="text-blue-800/70 dark:text-blue-200/70 leading-relaxed">Simply enter the domain you want (e.g. yourname.com) and we will check its availability and handle the purchase on your behalf. The domain cost is passed on at the same price we pay — no markup.</p>
                                <div class="mt-3 pt-3 border-t border-blue-500/20">
                                    <p class="text-blue-800/70 dark:text-blue-200/70">Not sure what domain to choose or need help finding one? Contact us and we will help you find the perfect domain.</p>
                                    <a href="https://t.me/{{ config('nashub.support_telegram', 'nasdigital') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 mt-2 text-blue-700 dark:text-blue-300 font-medium hover:underline">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.28-.02-.12.02-2.02 1.28-5.69 3.77-.54.37-1.03.55-1.47.54-.48-.01-1.41-.27-2.1-.5-.85-.28-1.52-.43-1.46-.9.03-.25.38-.5 1.04-.76 4.09-1.78 6.82-2.96 8.18-3.54 3.9-1.66 4.71-1.95 5.24-1.96.12 0 .37.03.54.17.14.12.18.28.2.45-.01.06.01.24 0 .38z"/></svg>
                                        Contact us for domain help
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Maintenance choice for custom domain --}}
                    <div class="glass rounded-2xl p-4 bg-purple-500/5 border border-purple-500/10">
                        <p class="text-sm font-medium text-gray-700 dark:text-white/70 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                            After your 3 free months, how would you like to pay?
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <label class="flex items-center gap-2 px-4 py-3 rounded-xl border cursor-pointer transition-all" :class="maintenanceChoice === 'monthly' ? 'bg-purple-500/10 border-purple-400 text-white' : 'border-gray-200 dark:border-white/10 text-gray-500 dark:text-white/50 hover:border-purple-400/50 dark:hover:border-white/30'">
                                <input type="radio" name="maintenance_preference" value="monthly" x-model="maintenanceChoice" class="sr-only">
                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center flex-shrink-0" :class="maintenanceChoice === 'monthly' ? 'border-purple-400' : 'border-gray-400'">
                                    <div class="w-2 h-2 rounded-full" :class="maintenanceChoice === 'monthly' ? 'bg-purple-400' : ''"></div>
                                </div>
                                <span class="text-sm font-medium">£{{ $formatted['custom_maint_monthly'] }}/month</span>
                            </label>
                            @if($yearlyPriceConfigured)
                            <label class="flex items-center gap-2 px-4 py-3 rounded-xl border cursor-pointer transition-all" :class="maintenanceChoice === 'yearly' ? 'bg-purple-500/10 border-purple-400 text-white' : 'border-gray-200 dark:border-white/10 text-gray-500 dark:text-white/50 hover:border-purple-400/50 dark:hover:border-white/30'">
                                <input type="radio" name="maintenance_preference" value="yearly" x-model="maintenanceChoice" class="sr-only">
                                <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center flex-shrink-0" :class="maintenanceChoice === 'yearly' ? 'border-purple-400' : 'border-gray-400'">
                                    <div class="w-2 h-2 rounded-full" :class="maintenanceChoice === 'yearly' ? 'bg-purple-400' : ''"></div>
                                </div>
                                <span class="text-sm font-medium">£{{ $formatted['custom_maint_yearly'] }}/year <span class="text-green-400 text-xs">(save £{{ $formatted['custom_yearly_save'] }})</span></span>
                            </label>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Add-ons --}}
        @if($availableAddons->isNotEmpty())
        <div class="glass-card p-5 sm:p-8 animate-scale-in" x-show="domainType">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 dark:text-white">Optional Add-ons</h3>
                    <p class="text-xs text-gray-500 dark:text-white/40">Enhance your portfolio with additional features</p>
                </div>
            </div>
            <div class="space-y-3">
                @foreach($availableAddons as $addon)
                @php $owned = in_array($addon->id, $ownedAddonIds); @endphp

                @if($owned)
                <div class="flex items-start gap-4 glass rounded-2xl p-4 border border-gray-200 dark:border-white/5 opacity-60">
                    <div class="mt-1 w-5 h-5 rounded bg-green-500/20 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3 h-3 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-0.5">
                            <p class="font-medium text-gray-800 dark:text-white">{{ $addon->name }}</p>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-green-500/20 text-green-400">Owned</span>
                        </div>
                        <p class="text-xs text-green-400/60">Already purchased</p>
                    </div>
                </div>
                @else
                <label class="flex items-start gap-4 glass rounded-2xl p-4 border transition-all cursor-pointer"
                    :class="selectedAddons.includes({{ $addon->id }}) ? 'border-purple-500 ring-2 ring-purple-500/20' : 'border-white/10 hover:border-purple-500/30'">
                    <input type="checkbox" name="addon_ids[]" value="{{ $addon->id }}"
                        x-model="selectedAddons"
                        class="mt-1 w-5 h-5 rounded border-gray-300 dark:border-white/10 text-purple-500 focus:ring-purple-500 flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-medium text-gray-800 dark:text-white">{{ $addon->name }}</p>
                                @if($addon->description)
                                <p class="text-sm text-gray-500 dark:text-white/40 mt-0.5 leading-relaxed">{{ $addon->description }}</p>
                                @endif
                            </div>
                            <div class="text-right flex-shrink-0">
                                @if($addon->is_free)
                                    <span class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Free
                                    </span>
                                @elseif($addon->has_active_offer)
                                    <p class="font-bold text-purple-400">{{ $addon->formatted_effective_price }}</p>
                                    <p class="text-xs text-gray-400 line-through">{{ $addon->formatted_price }}</p>
                                @else
                                    <p class="font-bold text-gray-800 dark:text-white">{{ $addon->formatted_price }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </label>
                @endif
                @endforeach
            </div>
            <div class="mt-4 p-4 rounded-2xl bg-purple-500/5 border border-purple-500/10"
                 x-show="selectedAddons.length > 0"
                 x-transition:enter="transition-all duration-300 ease-out"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-600 dark:text-white/60">Add-ons total (<span x-text="selectedAddons.length" class="font-medium"></span> selected)</span>
                    <span class="font-semibold text-gray-800 dark:text-white" x-text="'£' + (addonTotal / 100).toFixed(2)">£0.00</span>
                </div>
            </div>
        </div>
        @endif

        {{-- Coupon Code --}}
        <div class="glass-card p-5 sm:p-6 rounded-2xl border border-purple-500/10 space-y-3">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                <span class="text-sm font-medium text-gray-700 dark:text-white/70">Have a coupon code?</span>
            </div>
            <template x-if="!couponApplied">
                <div class="flex gap-2">
                    <input type="text" x-model="couponCode" placeholder="Enter coupon code"
                        class="flex-1 px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm uppercase"
                        @keyup.enter="applyCoupon">
                    <button type="button" @click="applyCoupon" :disabled="couponLoading"
                        class="px-4 py-2 rounded-xl bg-purple-500 text-white text-sm font-medium hover:bg-purple-600 disabled:opacity-50 transition">
                        <span x-show="!couponLoading">Apply</span>
                        <span x-show="couponLoading" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                    </button>
                </div>
            </template>
            <template x-if="couponError">
                <p class="text-xs text-red-400 flex items-center gap-1" x-text="couponError"></p>
            </template>
            <template x-if="couponApplied">
                <div class="flex items-center justify-between p-3 rounded-xl bg-purple-500/10 border border-purple-500/20">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-sm font-medium text-purple-400" x-text="couponApplied.code"></span>
                        <span class="text-xs text-gray-400">— <span x-text="couponApplied.discount_percent"></span>% off</span>
                    </div>
                    <button type="button" @click="removeCoupon" class="text-xs text-red-400 hover:underline">Remove</button>
                </div>
            </template>
            <input type="hidden" name="coupon_code" x-model="couponCode">
        </div>

        {{-- Total & Summary --}}
        <div class="glass-card p-5 sm:p-6 rounded-2xl bg-gradient-to-br from-orange-500/5 to-transparent border border-orange-500/10 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600 dark:text-white/60">Setup fee</span>
                <span class="font-medium text-gray-800 dark:text-white" x-text="'£' + (setupFee / 100).toFixed(2)">£{{ $formatted['sub_setup'] }}</span>
            </div>
            <template x-if="addonTotal > 0">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600 dark:text-white/60">Add-ons</span>
                    <span class="font-medium text-purple-400" x-text="'£' + (addonTotal / 100).toFixed(2)"></span>
                </div>
            </template>
            <template x-if="discountAmount > 0">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600 dark:text-white/60">Discount (<span x-text="couponApplied?.discount_percent"></span>%)</span>
                    <span class="font-medium text-green-400" x-text="'-£' + (discountAmount / 100).toFixed(2)"></span>
                </div>
            </template>
            <div class="pt-3 border-t border-orange-500/10">
                <div class="flex items-center justify-between">
                    <span class="font-semibold text-gray-800 dark:text-white">Total to pay now</span>
                    <span class="text-xl font-bold" :class="couponApplied ? 'text-green-400' : 'text-orange-400'" x-text="'£' + (discountedTotal / 100).toFixed(2)"></span>
                </div>
                <template x-if="couponApplied && discountedTotal === 0">
                    <p class="text-xs text-green-400 mt-1 text-right">Free — no payment required</p>
                </template>
            </div>
            <div class="flex items-start gap-3 pt-2">
                <div class="w-8 h-8 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="text-xs text-gray-500 dark:text-white/50">
                    <p>Your first <strong class="text-green-400">3 months of hosting are free</strong>. After that, the maintenance plan you selected will apply.</p>
                </div>
            </div>
        </div>

        <button type="submit" :disabled="submitting" class="btn-primary w-full text-base py-4 flex items-center justify-center gap-2 group" :class="{ 'opacity-60 cursor-not-allowed': submitting }">
            <template x-if="!submitting">
                <span>
                    Continue to Payment
                    <span class="text-sm opacity-70" x-text="'– £' + (discountedTotal / 100).toFixed(2)"></span>
                </span>
            </template>
            <template x-if="submitting">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Processing...
                </span>
            </template>
            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
        </button>
    </form>
</div>
@endsection

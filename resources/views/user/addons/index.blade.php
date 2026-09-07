@extends('layouts.user')

@section('page_title', 'Add-ons')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Add-ons</h1>
            <p class="text-sm text-gray-500 dark:text-white/50 mt-1">Enhance your portfolio with additional features</p>
        </div>
    </div>

    {{-- Add-ons Guide --}}
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <x-user.guide title="Guide" id="addons">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-user.guide-panel title="What Are Add-ons?" color="blue">
                    Add-ons are extra features you can add to your portfolio. They are one-time purchases that enhance your site with capabilities like a contact form, extra pages, or domain connection.
                </x-user.guide-panel>
                <x-user.guide-panel title="How to Purchase" color="green">
                    <strong>1.</strong> Browse the available add-ons below<br>
                    <strong>2.</strong> Check the ones you want<br>
                    <strong>3.</strong> Review the total price<br>
                    <strong>4.</strong> Click "Purchase Selected Add-ons"<br>
                    <strong>5.</strong> Complete payment on Stripe
                </x-user.guide-panel>
            </div>
            <x-user.guide-panel title="Tips" color="gray">
                • You need to purchase a package first before you can add add-ons<br>
                • Add-on prices are shown including any discounts<br>
                • Have a coupon code? Enter it before checkout for a discount<br>
                • Add-ons are applied to your portfolio immediately after payment
            </x-user.guide-panel>
        </x-user.guide>
    </div>

    @if(!$hasPackage)
    <div class="glass-card p-8 text-center animate-scale-in">
        <div class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Purchase a Package First</h3>
        <p class="text-sm text-gray-500 dark:text-white/50 max-w-md mx-auto mb-6">You need to purchase a domain package before you can add add-ons to your portfolio.</p>
        <a href="{{ route('user.packages.choose') }}" class="btn-primary px-6 py-2 inline-block">Choose Your Package</a>
    </div>
    @else
    <div     x-data="{
        selectedAddons: [],
        addonPrices: @js($availableAddons->mapWithKeys(fn($a) => [$a->id => $a->effective_price])),
        submitting: false,
        couponCode: '',
        couponApplied: null,
        couponError: '',
        couponLoading: false,
        get totalPrice() {
            return this.selectedAddons.reduce((sum, id) => sum + (this.addonPrices[id] || 0), 0);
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
        toggleAddon(id) {
            if (this.selectedAddons.includes(id)) {
                this.selectedAddons = this.selectedAddons.filter(a => a !== id);
            } else {
                this.selectedAddons.push(id);
            }
        },
        applyCoupon() {
            if (!this.couponCode.trim()) return;
            this.couponLoading = true;
            this.couponError = '';
            fetch('{{ route('user.coupons.validate') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ code: this.couponCode, type: 'addon_purchase', amount: this.totalPrice })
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
        }
    }">
        @if($availableAddons->isEmpty())
        <div class="glass-card p-8 text-center animate-scale-in">
            <div class="w-16 h-16 rounded-2xl bg-gray-500/10 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">No Add-ons Available</h3>
            <p class="text-sm text-gray-500 dark:text-white/50">There are no add-ons available at the moment. Check back later!</p>
        </div>
        @elseif($allOwned)
        <div class="glass-card p-8 text-center animate-scale-in">
            <div class="w-16 h-16 rounded-2xl bg-green-500/10 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">All Add-ons Owned</h3>
            <p class="text-sm text-gray-500 dark:text-white/50">You already own every available add-on. Check back later for new ones.</p>
        </div>
        @else
        <form action="{{ route('user.payments.checkout') }}" method="POST" @submit="submitting = true">
            @csrf
            <input type="hidden" name="type" value="addon_purchase">

            <div class="grid gap-4">
                @foreach($availableAddons as $addon)
                @php($owned = in_array($addon->id, $ownedAddonIds, true))
                <div class="glass-card p-5 sm:p-6 animate-scale-in {{ $owned ? 'opacity-60' : '' }}" @animationend.once="$el.classList.remove('animate-scale-in')">
                    <div class="flex items-start gap-4">
                        @if($addon->image_url)
                        <div class="flex-shrink-0 w-20 h-20 sm:w-24 sm:h-24 rounded-xl overflow-hidden bg-white/5">
                            <img src="{{ $addon->image_url }}" alt="{{ $addon->name }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
                        </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-1">
                                <h3 class="font-semibold text-gray-800 dark:text-white">{{ $addon->name }}</h3>
                                @if($owned)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-green-500/20 text-green-400">Owned</span>
                                @endif
                            </div>
                            @if($addon->description)
                            <p class="text-sm text-gray-500 dark:text-white/50">{{ $addon->description }}</p>
                            @endif
                        </div>
                        <div class="text-right flex-shrink-0">
                            @if($owned)
                                <p class="text-sm text-green-400 font-medium">Purchased</p>
                            @else
                                @if($addon->has_active_offer)
                                    <p class="text-lg font-bold text-purple-400">
                                        @if($addon->is_free)
                                            <span class="text-green-400">FREE</span>
                                        @else
                                            £{{ number_format($addon->effective_price / 100, 2) }}
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-400 line-through">{{ $addon->formatted_price }}</p>
                                @else
                                    <p class="text-lg font-bold text-gray-800 dark:text-white">
                                        @if($addon->is_free)
                                            <span class="text-green-400">FREE</span>
                                        @else
                                            £{{ number_format($addon->effective_price / 100, 2) }}
                                        @endif
                                    </p>
                                @endif
                                @if($addon->has_active_offer && $addon->offer_ends_at)
                                <p class="text-[10px] text-yellow-400 mt-1">Offer ends {{ $addon->offer_ends_at->format('d M Y') }}</p>
                                @endif
                            @endif
                        </div>
                    </div>
                    @unless($owned)
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-white/5">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="addon_ids[]" value="{{ $addon->id }}"
                                @change="toggleAddon({{ $addon->id }})"
                                class="w-5 h-5 rounded border-gray-300 dark:border-white/10 text-purple-500 focus:ring-purple-500">
                            <span class="text-sm text-gray-600 dark:text-white/60">Select this add-on</span>
                        </label>
                    </div>
                    @endunless
                </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="glass-card p-5 sm:p-6 mt-6 sticky bottom-4" x-show="selectedAddons.length > 0" x-cloak>
                <template x-if="!couponApplied">
                    <div class="flex gap-2 mb-4">
                        <input type="text" x-model="couponCode" placeholder="Coupon code" maxlength="50"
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
                    <p class="text-xs text-red-400 mb-3 flex items-center gap-1" x-text="couponError"></p>
                </template>
                <template x-if="couponApplied">
                    <div class="flex items-center justify-between p-3 rounded-xl bg-purple-500/10 border border-purple-500/20 mb-4">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="text-sm font-medium text-purple-400" x-text="couponApplied.code"></span>
                            <span class="text-xs text-gray-400">— <span x-text="couponApplied.discount_percent"></span>% off</span>
                        </div>
                        <button type="button" @click="removeCoupon" class="text-xs text-red-400 hover:underline">Remove</button>
                    </div>
                </template>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-white/50">
                            <span x-text="selectedAddons.length"></span> add-on(s) selected
                        </p>
                        <template x-if="!couponApplied">
                            <p class="text-2xl font-bold text-purple-400" x-text="'£' + (totalPrice / 100).toFixed(2)">£0.00</p>
                        </template>
                        <template x-if="couponApplied">
                            <div>
                                <p class="text-lg font-bold text-green-400" x-text="'£' + (discountedTotal / 100).toFixed(2)"></p>
                                <p class="text-xs text-gray-400 line-through" x-text="'£' + (totalPrice / 100).toFixed(2)"></p>
                            </div>
                        </template>
                    </div>
                    <input type="hidden" name="coupon_code" x-model="couponCode">
                    <button type="submit" :disabled="submitting" class="btn-primary px-6 py-3">
                        <span x-show="!submitting">
                            <template x-if="!couponApplied || discountedTotal > 0">Purchase Add-ons</template>
                            <template x-if="couponApplied && discountedTotal === 0">Get Free</template>
                        </span>
                        <span x-show="submitting" class="inline-flex items-center gap-2">
                            <span class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                            Processing...
                        </span>
                    </button>
                </div>
            </div>
        </form>
        @endif
    </div>
    @endif
</div>
@endsection
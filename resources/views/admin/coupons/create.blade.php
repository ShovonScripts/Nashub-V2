@extends('layouts.admin')

@section('page_title', 'Create Coupon')

@section('content')
<div class="glass-card animate-scale-in max-w-2xl">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <h2 class="text-xl font-semibold">Create New Coupon</h2>
    </div>
    <form action="{{ route('admin.coupons.store') }}" method="POST" class="p-6 space-y-6">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="code" class="block text-sm font-medium mb-2">Coupon Code <span class="text-red-400">*</span></label>
                <input type="text" name="code" id="code" value="{{ old('code') }}" required placeholder="e.g. SUMMER50"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 uppercase @error('code') border-red-500 @enderror"
                    oninput="this.value = this.value.toUpperCase()">
                <p class="text-xs text-gray-500 mt-1">Letters, numbers, underscores, and hyphens only. Auto-capitalized.</p>
                @error('code')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="discount_percent" class="block text-sm font-medium mb-2">Discount (%) <span class="text-red-400">*</span></label>
                <div class="relative">
                    <input type="number" name="discount_percent" id="discount_percent" value="{{ old('discount_percent', 10) }}" required min="1" max="100"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('discount_percent') border-red-500 @enderror">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-400 dark:text-white/30 pointer-events-none">%</span>
                </div>
                <p class="text-xs text-gray-500 mt-1">Enter 100 for a completely free checkout (Stripe skipped).</p>
                @error('discount_percent')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-3">Valid for Payment Types <span class="text-red-400">*</span></label>
            <div class="grid grid-cols-2 gap-3">
                @foreach(['setup_fee', 'maintenance', 'addon_purchase', 'additional_update'] as $pt)
                <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-300 dark:border-white/10 cursor-pointer hover:bg-gray-50 dark:hover:bg-white/5 transition">
                    <input type="checkbox" name="payment_types[]" value="{{ $pt }}"
                        {{ in_array($pt, old('payment_types', [])) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-300 dark:border-white/10 text-orange-500 focus:ring-orange-500">
                    <span class="text-sm capitalize">{{ str_replace('_', ' ', $pt) }}</span>
                </label>
                @endforeach
            </div>
            @error('payment_types')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            @error('payment_types.*')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-3">Valid for Domain Types</label>
            <p class="text-xs text-gray-500 mb-2">Leave unchecked to allow all domain types.</p>
            <div class="grid grid-cols-2 gap-3">
                @foreach(['subdomain', 'custom_domain'] as $dt)
                <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-300 dark:border-white/10 cursor-pointer hover:bg-gray-50 dark:hover:bg-white/5 transition">
                    <input type="checkbox" name="domain_types[]" value="{{ $dt }}"
                        {{ in_array($dt, old('domain_types', [])) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-300 dark:border-white/10 text-emerald-500 focus:ring-emerald-500">
                    <span class="text-sm capitalize">{{ str_replace('_', ' ', $dt) }}</span>
                </label>
                @endforeach
            </div>
            @error('domain_types')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="min_amount" class="block text-sm font-medium mb-2">Minimum Purchase Amount (pence)</label>
                <input type="number" name="min_amount" id="min_amount" value="{{ old('min_amount') }}" min="0"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('min_amount') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Optional. Minimum cart total required for this coupon in pence (e.g. 1000 = £10.00).</p>
                @error('min_amount')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="max_uses" class="block text-sm font-medium mb-2">Maximum Uses</label>
                <input type="number" name="max_uses" id="max_uses" value="{{ old('max_uses') }}" min="1"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('max_uses') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Optional. Leave empty for unlimited uses.</p>
                @error('max_uses')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="expires_at" class="block text-sm font-medium mb-2">Expiration Date</label>
                <input type="datetime-local" name="expires_at" id="expires_at" value="{{ old('expires_at') }}"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                <p class="text-xs text-gray-500 mt-1">Optional. Coupon will become invalid after this date.</p>
                @error('expires_at')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="is_active" class="block text-sm font-medium mb-2">Status</label>
                <div class="flex items-center gap-3 h-[42px]">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-300 dark:border-white/10 text-orange-500 focus:ring-orange-500">
                    <label for="is_active" class="text-sm">Active (can be used at checkout)</label>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary px-6 py-2">Create Coupon</button>
            <a href="{{ route('admin.coupons.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-white/50 dark:hover:text-white text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection

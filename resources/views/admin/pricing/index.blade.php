@extends('layouts.admin')

@section('page_title', 'Pricing Configuration')

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.pricing.update') }}" method="POST" class="space-y-6">
        @csrf

        {{-- NasHub Subdomain Package --}}
        <div class="glass-card p-8 animate-slide-up">
            <div class="flex items-center gap-3 mb-2">
                <span class="w-8 h-8 rounded-lg bg-orange-500/10 text-orange-500 flex items-center justify-center text-sm font-bold">S</span>
                <h2 class="text-xl font-bold">{{ $all['subdomain']['label'] ?? 'NasHub Subdomain' }}</h2>
            </div>
            <p class="text-sm text-gray-500 dark:text-white/40 mb-6">{{ $all['subdomain']['url_example'] ?? 'yourname.nashub.uk' }} — Manage pricing for the subdomain package</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Setup Fee (pence)</label>
                    <input type="number" name="subdomain[setup_fee]" value="{{ old('subdomain.setup_fee', $all['subdomain']['setup_fee'] ?? 1000) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="999999" required>
                    <p class="text-xs text-gray-400 mt-1">£{{ number_format(($all['subdomain']['setup_fee'] ?? 1000) / 100, 2) }} currently</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Free Months</label>
                    <input type="number" name="subdomain[free_months]" value="{{ old('subdomain.free_months', $all['subdomain']['free_months'] ?? 3) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="12" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Maintenance Fee (pence)</label>
                    <input type="number" name="subdomain[maintenance_fee]" value="{{ old('subdomain.maintenance_fee', $all['subdomain']['maintenance_fee'] ?? 1200) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="999999" required>
                    <p class="text-xs text-gray-400 mt-1">£{{ number_format(($all['subdomain']['maintenance_fee'] ?? 1200) / 100, 2) }}/year</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Maintenance Period</label>
                    <select name="subdomain[maintenance_period]" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" required>
                        <option value="year" {{ (old('subdomain.maintenance_period', $all['subdomain']['maintenance_period'] ?? 'year') === 'year') ? 'selected' : '' }}>Yearly</option>
                        <option value="month" {{ (old('subdomain.maintenance_period', $all['subdomain']['maintenance_period'] ?? 'year') === 'month') ? 'selected' : '' }}>Monthly</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Label</label>
                    <input type="text" name="subdomain[label]" value="{{ old('subdomain.label', $all['subdomain']['label'] ?? 'NasHub Subdomain') }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" maxlength="255" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">URL Example</label>
                    <input type="text" name="subdomain[url_example]" value="{{ old('subdomain.url_example', $all['subdomain']['url_example'] ?? 'yourname.nashub.uk') }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" maxlength="255" required>
                </div>
            </div>
        </div>

        {{-- Custom Domain Package --}}
        <div class="glass-card p-8 animate-slide-up">
            <div class="flex items-center gap-3 mb-2">
                <span class="w-8 h-8 rounded-lg bg-purple-500/10 text-purple-500 flex items-center justify-center text-sm font-bold">C</span>
                <h2 class="text-xl font-bold">{{ $all['custom_domain']['label'] ?? 'Custom Domain' }}</h2>
            </div>
            <p class="text-sm text-gray-500 dark:text-white/40 mb-6">{{ $all['custom_domain']['url_example'] ?? 'yourname.com' }} — Manage pricing for the custom domain package</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Setup Fee (pence)</label>
                    <input type="number" name="custom_domain[setup_fee]" value="{{ old('custom_domain.setup_fee', $all['custom_domain']['setup_fee'] ?? 1200) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="999999" required>
                    <p class="text-xs text-gray-400 mt-1">£{{ number_format(($all['custom_domain']['setup_fee'] ?? 1200) / 100, 2) }} currently</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Free Months</label>
                    <input type="number" name="custom_domain[free_months]" value="{{ old('custom_domain.free_months', $all['custom_domain']['free_months'] ?? 3) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="12" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Monthly Maintenance (pence)</label>
                    <input type="number" name="custom_domain[maintenance_fee]" value="{{ old('custom_domain.maintenance_fee', $all['custom_domain']['maintenance_fee'] ?? 500) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="999999" required>
                    <p class="text-xs text-gray-400 mt-1">£{{ number_format(($all['custom_domain']['maintenance_fee'] ?? 500) / 100, 2) }}/month</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Maintenance Period</label>
                    <select name="custom_domain[maintenance_period]" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" required>
                        <option value="month" {{ (old('custom_domain.maintenance_period', $all['custom_domain']['maintenance_period'] ?? 'month') === 'month') ? 'selected' : '' }}>Monthly</option>
                        <option value="year" {{ (old('custom_domain.maintenance_period', $all['custom_domain']['maintenance_period'] ?? 'month') === 'year') ? 'selected' : '' }}>Yearly</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Yearly Maintenance (pence)</label>
                    <input type="number" name="custom_domain[maintenance_fee_yearly]" value="{{ old('custom_domain.maintenance_fee_yearly', $all['custom_domain']['maintenance_fee_yearly'] ?? 5000) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="999999" required>
                    <p class="text-xs text-gray-400 mt-1">£{{ number_format(($all['custom_domain']['maintenance_fee_yearly'] ?? 5000) / 100, 2) }}/year</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Yearly Maintenance (normal price, pence)</label>
                    <input type="number" name="custom_domain[maintenance_fee_yearly_normal]" value="{{ old('custom_domain.maintenance_fee_yearly_normal', $all['custom_domain']['maintenance_fee_yearly_normal'] ?? 6000) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="999999" required>
                    <p class="text-xs text-gray-400 mt-1">£{{ number_format(($all['custom_domain']['maintenance_fee_yearly_normal'] ?? 6000) / 100, 2) }}/year (normal)</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Label</label>
                    <input type="text" name="custom_domain[label]" value="{{ old('custom_domain.label', $all['custom_domain']['label'] ?? 'Custom Domain') }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" maxlength="255" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">URL Example</label>
                    <input type="text" name="custom_domain[url_example]" value="{{ old('custom_domain.url_example', $all['custom_domain']['url_example'] ?? 'yourname.com') }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" maxlength="255" required>
                </div>
            </div>
        </div>

        {{-- Global Pricing --}}
        <div class="glass-card p-8 animate-slide-up">
            <div class="flex items-center gap-3 mb-2">
                <span class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center text-sm font-bold">G</span>
                <h2 class="text-xl font-bold">Global Pricing</h2>
            </div>
            <p class="text-sm text-gray-500 dark:text-white/40 mb-6">Update costs, additional updates, and free update allowance</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Major Update Cost (pence)</label>
                    <input type="number" name="major_update" value="{{ old('major_update', $all['major_update'] ?? 1000) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="999999" required>
                    <p class="text-xs text-gray-400 mt-1">£{{ number_format(($all['major_update'] ?? 1000) / 100, 2) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Additional Update Cost (pence)</label>
                    <input type="number" name="additional_update" value="{{ old('additional_update', $all['additional_update'] ?? 500) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="999999" required>
                    <p class="text-xs text-gray-400 mt-1">£{{ number_format(($all['additional_update'] ?? 500) / 100, 2) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Free Updates Per Month</label>
                    <input type="number" name="updates[free_per_month]" value="{{ old('updates.free_per_month', $all['updates']['free_per_month'] ?? 1) }}" class="w-full rounded-xl border border-gray-200 dark:border-white/5 bg-white dark:bg-white/5 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" min="0" max="100" required>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-xl transition-all duration-300 shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40">
                Save All Pricing
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('page_title', 'Coupons')

@section('content')
<div class="glass-card animate-scale-in overflow-hidden">
    <div class="p-6 border-b border-gray-200 dark:border-white/10 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold">All Coupons</h2>
            <p class="text-sm text-gray-500 dark:text-white/40 mt-0.5">{{ $coupons->count() }} coupon(s)</p>
        </div>
        <a href="{{ route('admin.coupons.create') }}" class="btn-primary text-sm px-4 py-2 inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Coupon
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                    <th class="pb-3 px-6 pt-3">Code</th>
                    <th class="pb-3 px-6 pt-3">Discount</th>
                    <th class="pb-3 px-6 pt-3">Payment Types</th>
                    <th class="pb-3 px-6 pt-3">Domain Types</th>
                    <th class="pb-3 px-6 pt-3">Min Amount</th>
                    <th class="pb-3 px-6 pt-3">Usage</th>
                    <th class="pb-3 px-6 pt-3">Expires</th>
                    <th class="pb-3 px-6 pt-3">Status</th>
                    <th class="pb-3 px-6 pt-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-orange-50 dark:hover:bg-orange-500/[0.03] transition-colors duration-150">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-2">
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-orange-500/10 to-amber-500/5 border border-orange-500/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                            </div>
                            <div>
                                <code class="text-sm font-mono font-semibold px-2 py-0.5 rounded bg-gray-100 dark:bg-white/5 text-gray-800 dark:text-white/80">{{ $coupon->code }}</code>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="text-sm font-semibold text-purple-600 dark:text-purple-400">{{ $coupon->discount_percent }}%</span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex flex-wrap gap-1">
                            @foreach($coupon->paymentTypePivots as $pt)
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-blue-500/10 text-blue-600 dark:text-blue-400 capitalize">{{ str_replace('_', ' ', $pt->payment_type) }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        @php $domains = $coupon->domainTypePivots; @endphp
                        @if($domains->isNotEmpty())
                        <div class="flex flex-wrap gap-1">
                            @foreach($domains as $dt)
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 capitalize">{{ str_replace('_', ' ', $dt->domain_type) }}</span>
                            @endforeach
                        </div>
                        @else
                        <span class="text-xs text-gray-400 dark:text-white/30">All</span>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        @if($coupon->min_amount)
                        <span class="text-sm">£{{ number_format($coupon->min_amount / 100, 2) }}</span>
                        @else
                        <span class="text-xs text-gray-400 dark:text-white/30">—</span>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium">{{ $coupon->used_count }}</span>
                            @if($coupon->max_uses)
                            <span class="text-xs text-gray-400">/ {{ $coupon->max_uses }}</span>
                            <div class="w-16 h-1.5 rounded-full bg-gray-200 dark:bg-white/10 overflow-hidden">
                                <div class="h-full rounded-full {{ $coupon->used_count >= $coupon->max_uses ? 'bg-red-500' : 'bg-emerald-500' }}" style="width: {{ min(100, ($coupon->used_count / $coupon->max_uses) * 100) }}%"></div>
                            </div>
                            @else
                            <span class="text-xs text-gray-400">∞</span>
                            @endif
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        @if($coupon->expires_at)
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs text-gray-600 dark:text-white/60">{{ $coupon->expires_at->format('d M Y') }}</span>
                            @if($coupon->expires_at->isPast())
                            <span class="px-1.5 py-0.5 rounded-full text-[9px] font-semibold bg-red-500/15 text-red-500 dark:text-red-400">Expired</span>
                            @endif
                        </div>
                        @else
                        <span class="text-xs text-gray-400 dark:text-white/30">Never</span>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        <form action="{{ route('admin.coupons.toggle-active', $coupon->id) }}" method="POST">
                            @csrf
                            <div class="flex items-center gap-2">
                                <button type="submit" class="relative inline-flex h-5 w-9 items-center rounded-full transition-all duration-300 {{ $coupon->is_active ? 'bg-emerald-500' : 'bg-red-500' }}">
                                    <span class="inline-block h-3.5 w-3.5 rounded-full bg-white shadow transition-all duration-300 {{ $coupon->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                </button>
                                <span class="text-xs {{ $coupon->is_active ? 'text-emerald-600 dark:text-emerald-400 font-medium' : 'text-red-500 dark:text-red-400 font-medium' }}">{{ $coupon->is_active ? 'Active' : 'Inactive' }}</span>
                            </div>
                        </form>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                               class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-blue-500/20 text-blue-600 dark:text-blue-400 text-xs font-medium hover:bg-blue-500/10 hover:border-blue-500/30 transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit
                            </a>
                            <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="inline-flex">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this coupon?')"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-red-500/20 text-red-600 dark:text-red-400 text-xs font-medium hover:bg-red-500/10 hover:border-red-500/30 transition-all duration-200">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="flex flex-col items-center justify-center py-16">
                            <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            </div>
                            <p class="text-sm font-medium text-gray-500 dark:text-white/40">No coupons yet</p>
                            <p class="text-xs text-gray-400 dark:text-white/20 mt-1">Create your first coupon to get started.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

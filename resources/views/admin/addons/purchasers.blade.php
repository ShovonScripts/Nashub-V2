@extends('layouts.admin')

@section('page_title', 'Purchasers - ' . $addon->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.addons.index') }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-500 mb-2 inline-block">&larr; Back to Add-ons</a>
            <h1 class="text-2xl font-bold">{{ $addon->name }}</h1>
            <p class="text-sm text-gray-500 dark:text-white/50 mt-1">{{ $purchasers->total() }} user(s) purchased this add-on</p>
        </div>
        <a href="{{ route('admin.addons.edit', $addon->id) }}" class="btn-primary text-sm px-4 py-2">Edit Add-on</a>
    </div>

    <div class="glass-card animate-scale-in">
        <div class="p-6 border-b border-gray-200 dark:border-white/10 flex justify-between items-center">
            <h2 class="text-xl font-semibold">Purchased Users</h2>
            <span class="text-sm text-gray-500 dark:text-white/50">{{ $purchasers->total() }} total</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                        <th class="pb-3 px-6 font-medium">User</th>
                        <th class="pb-3 px-6 font-medium">Email</th>
                        <th class="pb-3 px-6 font-medium">Price Paid</th>
                        <th class="pb-3 px-6 font-medium">Purchase Date</th>
                        <th class="pb-3 px-6 font-medium">Payment ID</th>
                        <th class="pb-3 px-6 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchasers as $purchase)
                    <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                        <td class="py-4 px-6">
                            @if($purchase->user)
                            <a href="{{ route('admin.users.edit', $purchase->user->id) }}" class="font-medium text-gray-800 dark:text-white hover:text-orange-600 dark:hover:text-orange-400 transition-colors">{{ $purchase->user->name }}</a>
                            @else
                            <span class="font-medium text-gray-400">Deleted User</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-gray-600 dark:text-white/60">
                            @if($purchase->user)
                            <a href="{{ route('admin.users.edit', $purchase->user->id) }}" class="hover:text-orange-600 dark:hover:text-orange-400 transition-colors">{{ $purchase->user->email }}</a>
                            @else
                            <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            @if($purchase->price_paid === 0)
                                <span class="text-green-400 font-medium">Free</span>
                            @else
                                £{{ number_format($purchase->price_paid / 100, 2) }}
                            @endif
                        </td>
                        <td class="py-4 px-6 text-gray-600 dark:text-white/60">
                            {{ $purchase->purchased_at ? $purchase->purchased_at->format('d M Y H:i') : '—' }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-xs font-mono text-gray-500 dark:text-white/50">{{ $purchase->payment_id ?? '—' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            @php
                                $paymentStatus = $purchase->payment->status ?? null;
                            @endphp
                            @if($paymentStatus === 'completed')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400">Active</span>
                            @elseif($paymentStatus === 'pending' || $paymentStatus === 'processing')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400">Pending</span>
                            @elseif($paymentStatus === 'failed')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400">Failed</span>
                            @elseif($paymentStatus === 'refunded' || $paymentStatus === 'partially_refunded')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-orange-500/20 text-orange-400">Refunded</span>
                            @elseif($purchase->purchased_at)
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400">Active</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-500/20 text-gray-400">{{ $paymentStatus ? ucfirst($paymentStatus) : 'Incomplete' }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                        <div class="flex flex-col items-center justify-center py-16">
                            <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-gray-400 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                            </div>
                            <p class="text-sm font-medium text-gray-500 dark:text-white/40">No purchases yet</p>
                            <p class="text-xs text-gray-400 dark:text-white/20 mt-1">This add-on hasn't been purchased by anyone.</p>
                        </div>
                    </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($purchasers->hasPages())
        <div class="p-4 border-t border-gray-200 dark:border-white/10">
            {{ $purchasers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
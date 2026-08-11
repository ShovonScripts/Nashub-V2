@extends('layouts.admin')

@section('page_title', 'User Details')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="glass-card p-8 animate-scale-in">
        <h2 class="text-xl font-semibold mb-4">User Information</h2>
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50">Name:</dt><dd>{{ $user->name }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50">Email:</dt><dd>{{ $user->email }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50">Role:</dt><dd class="capitalize">{{ $user->role }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50">Joined:</dt><dd>{{ $user->created_at->format('d M Y') }}</dd></div>
        </dl>
    </div>

    @if($user->profile)
    <div class="glass-card p-8">
        <h2 class="text-xl font-semibold mb-4">Profile</h2>
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50">Full Name:</dt><dd>{{ $user->profile->full_name }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50">Profession:</dt><dd>{{ $user->profile->profession ?? '-' }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50">Status:</dt><dd class="capitalize">{{ str_replace('_', ' ', $user->profile->status) }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50">Slug:</dt><dd>{{ $user->profile->slug }}</dd></div>
        </dl>
    </div>

    <div class="glass-card p-8 border-orange-500/20 bg-orange-500/5">
        <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            Plan & Subscription
        </h2>
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div class="glass rounded-xl p-3">
                <dt class="text-gray-500 dark:text-white/50">Plan Type:</dt>
                <dd class="capitalize font-medium text-orange-400">{{ str_replace('_', ' ', $user->profile->domain_type) }}</dd>
            </div>
            <div class="glass rounded-xl p-3">
                <dt class="text-gray-500 dark:text-white/50">Domain/URL:</dt>
                <dd class="font-mono text-xs">
                    @if($user->profile->domain_type === 'subdomain')
                        {{ $user->profile->slug }}.nashub.uk
                    @else
                        {{ $user->profile->custom_domain ?? 'Not set' }}
                    @endif
                </dd>
            </div>
            <div class="glass rounded-xl p-3">
                <dt class="text-gray-500 dark:text-white/50">Subscription:</dt>
                <dd>
                    @if($user->subscribed('default'))
                        <span class="text-green-400 font-medium">Active</span>
                    @else
                        <span class="text-red-400 font-medium">Inactive</span>
                    @endif
                </dd>
            </div>
            <div class="glass rounded-xl p-3">
                <dt class="text-gray-500 dark:text-white/50">Free Updates (This Month):</dt>
                <dd>
                    <span class="{{ $freeUpdatesUsed >= 1 ? 'text-red-400' : 'text-green-400' }} font-medium">
                        {{ $freeUpdatesUsed }}/1 Used
                    </span>
                </dd>
            </div>
        </dl>
    </div>
    @endif

    @if($user->applications->count() > 0)
    <div class="glass-card p-8">
        <h2 class="text-xl font-semibold mb-4">Applications</h2>
        <div class="space-y-3">
            @foreach($user->applications as $app)
            <div class="flex justify-between items-center p-3 glass rounded-xl">
                <span class="capitalize">{{ str_replace('_', ' ', $app->status) }}</span>
                <span class="text-gray-500 dark:text-white/50 text-sm">{{ $app->submitted_at?->format('d M Y') ?? '-' }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($user->payments->count() > 0)
    <div class="glass-card p-8">
        <h2 class="text-xl font-semibold mb-4">Payments</h2>
        <div class="space-y-3">
            @foreach($user->payments as $payment)
            <div class="flex justify-between items-center p-3 glass rounded-xl">
                <div>
                    <span class="capitalize">{{ str_replace('_', ' ', $payment->type) }}</span>
                    <span class="text-gray-500 dark:text-white/50 text-sm ml-2">{{ $payment->created_at->format('d M Y') }}</span>
                </div>
                <span class="font-semibold">{{ $payment->getFormattedAmount() }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    @if($user->addons->count() > 0)
    <div class="glass-card p-8">
        <h2 class="text-xl font-semibold mb-4">Purchased Add-ons</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                        <th class="pb-3 pr-6 font-medium">Add-on</th>
                        <th class="pb-3 pr-6 font-medium">Price Paid</th>
                        <th class="pb-3 pr-6 font-medium">Purchase Date</th>
                        <th class="pb-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($user->addons as $addon)
                    <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                        <td class="py-4 pr-6 font-medium text-gray-800 dark:text-white">{{ $addon->name }}</td>
                        <td class="py-4 pr-6">
                            @if($addon->pivot->price_paid === 0)
                                <span class="text-green-400 font-medium">Free</span>
                            @else
                                £{{ number_format($addon->pivot->price_paid / 100, 2) }}
                            @endif
                        </td>
                        <td class="py-4 pr-6 text-gray-600 dark:text-white/60">
                            {{ $addon->pivot->purchased_at ? \Illuminate\Support\Carbon::parse($addon->pivot->purchased_at)->format('d M Y H:i') : '—' }}
                        </td>
                        <td class="py-4">
                            @php
                                $paymentStatus = $addon->pivot->payment->status ?? null;
                            @endphp
                            @if($paymentStatus === 'completed')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400">Active</span>
                            @elseif($paymentStatus === 'pending' || $paymentStatus === 'processing')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400">Pending</span>
                            @elseif($paymentStatus === 'failed')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400">Failed</span>
                            @elseif($paymentStatus === 'refunded' || $paymentStatus === 'partially_refunded')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-orange-500/20 text-orange-400">Refunded</span>
                            @elseif($addon->pivot->purchased_at)
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400">Active</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-500/20 text-gray-400">{{ $paymentStatus ? ucfirst($paymentStatus) : 'Incomplete' }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

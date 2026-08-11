@extends('layouts.admin')

@section('page_title', 'Referral #' . $referral->id)

@section('content')
@php
    $badge = match($referral->status) {
        'pending_verification' => ['Pending verification', 'bg-blue-500/15 text-blue-600 dark:text-blue-400'],
        'rewarded_pending_hold' => ['On hold', 'bg-amber-500/15 text-amber-600 dark:text-amber-400'],
        'rewarded' => ['Rewarded', 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400'],
        'expired' => ['Expired', 'bg-gray-500/15 text-gray-500 dark:text-white/40'],
        'cancelled' => ['Voided', 'bg-red-500/15 text-red-500 dark:text-red-400'],
        default => [$referral->status, 'bg-gray-500/15 text-gray-500 dark:text-white/40'],
    };
@endphp

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.referrals.index') }}" class="p-2 rounded-lg border border-gray-200 dark:border-white/10 text-gray-500 dark:text-white/50 hover:text-orange-500 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-xl font-semibold text-gray-800 dark:text-white/90">Referral #{{ $referral->id }}</h1>
        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
        @if($referral->is_fraud)
        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-500/15 text-red-500 dark:text-red-400">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Fraud
        </span>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="glass-card animate-scale-in p-6">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30 mb-4">Details</h3>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between gap-3">
                <dt class="text-gray-500 dark:text-white/40">Referral code</dt>
                <dd><code class="font-mono px-1.5 py-0.5 rounded bg-gray-100 dark:bg-white/5 text-gray-700 dark:text-white/70">{{ $referral->referral_code }}</code></dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-gray-500 dark:text-white/40">Reward</dt>
                <dd class="font-semibold text-purple-600 dark:text-purple-400">{{ $referral->reward_amount !== null ? '£' . number_format($referral->reward_amount / 100, 2) : '—' }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-gray-500 dark:text-white/40">Created</dt>
                <dd class="text-gray-700 dark:text-white/70">{{ $referral->created_at->format('d M Y H:i') }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-gray-500 dark:text-white/40">Registration IP</dt>
                <dd class="text-gray-700 dark:text-white/70">{{ $referral->registration_ip ?? '—' }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-gray-500 dark:text-white/40">Hold until</dt>
                <dd class="text-gray-700 dark:text-white/70">{{ $referral->hold_until ? $referral->hold_until->format('d M Y H:i') : '—' }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-gray-500 dark:text-white/40">Finalized</dt>
                <dd class="text-gray-700 dark:text-white/70">{{ $referral->finalized_at ? $referral->finalized_at->format('d M Y H:i') : '—' }}</dd>
            </div>
            @if($referral->fraud_reason)
            <div>
                <dt class="text-gray-500 dark:text-white/40 mb-1">Fraud reason</dt>
                <dd class="text-sm text-red-500 dark:text-red-400 bg-red-500/5 border border-red-500/10 rounded-lg px-3 py-2">{{ $referral->fraud_reason }}</dd>
            </div>
            @endif
            @if($referral->registration_user_agent)
            <div>
                <dt class="text-gray-500 dark:text-white/40 mb-1">User agent</dt>
                <dd class="text-xs text-gray-500 dark:text-white/40 break-words">{{ $referral->registration_user_agent }}</dd>
            </div>
            @endif
        </dl>
    </div>

    <div class="glass-card animate-scale-in p-6">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30 mb-4">Referrer</h3>
        @if($referral->referrerUser)
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-orange-500/10 to-amber-500/5 border border-orange-500/10 flex items-center justify-center text-sm font-bold text-orange-500 flex-shrink-0">
                {{ mb_substr($referral->referrerUser->name, 0, 1) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-800 dark:text-white/80 truncate">{{ $referral->referrerUser->name }}</p>
                <p class="text-xs text-gray-500 dark:text-white/50 truncate">{{ $referral->referrerUser->email }}</p>
            </div>
        </div>
        <div class="rounded-xl bg-emerald-500/5 border border-emerald-500/10 p-4 mb-4">
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500 dark:text-white/50">Available credit</span>
                <span class="text-lg font-bold text-emerald-600 dark:text-emerald-400">£{{ number_format($availableBalance / 100, 2) }}</span>
            </div>
        </div>

        <form action="{{ route('admin.referrals.adjust-credit') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="user_id" value="{{ $referral->referrer_user_id }}">
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1">Adjustment amount (£)</label>
                <input type="number" name="delta" min="1" step="0.01" required placeholder="e.g. 3.00"
                       class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-white/10 bg-white/60 dark:bg-white/5 text-sm text-gray-700 dark:text-white/70 focus:outline-none focus:ring-1 focus:ring-orange-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1">Reason</label>
                <textarea name="reason" rows="2" required placeholder="Why is this adjustment being made?"
                          class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-white/10 bg-white/60 dark:bg-white/5 text-sm text-gray-700 dark:text-white/70 focus:outline-none focus:ring-1 focus:ring-orange-500"></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-3 py-2 rounded-lg text-xs font-semibold bg-emerald-500 text-white hover:bg-emerald-600 transition">
                    Add credit
                </button>
                <button type="submit" name="remove" value="1" onclick="return confirm('Remove this amount from the available balance?')"
                        class="flex-1 px-3 py-2 rounded-lg text-xs font-semibold bg-red-500/15 text-red-600 dark:text-red-400 hover:bg-red-500/25 transition">
                    Remove credit
                </button>
            </div>
        </form>
        @else
        <p class="text-sm text-gray-400 dark:text-white/30">Referrer account deleted.</p>
        @endif
    </div>

    <div class="glass-card animate-scale-in p-6">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30 mb-4">Referred</h3>
        @if($referral->referredUser)
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500/10 to-cyan-500/5 border border-blue-500/10 flex items-center justify-center text-sm font-bold text-blue-500 flex-shrink-0">
                {{ mb_substr($referral->referredUser->name, 0, 1) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-800 dark:text-white/80 truncate">{{ $referral->referredUser->name }}</p>
                <p class="text-xs text-gray-500 dark:text-white/50 truncate">{{ $referral->referredUser->email }}</p>
            </div>
        </div>
        @elseif(str_starts_with($referral->referral_code, 'ADJ-'))
        <p class="text-sm text-gray-400 dark:text-white/30">Manual credit adjustment — no referred user.</p>
        @else
        <p class="text-sm text-gray-400 dark:text-white/30">Referred account deleted.</p>
        @endif
    </div>
</div>

@if(in_array($referral->status, ['pending_verification', 'rewarded_pending_hold'], true))
<div class="glass-card animate-scale-in p-6 mb-6">
    <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-white/30 mb-4">Actions</h3>
    <div class="flex flex-wrap gap-3">
        <form action="{{ route('admin.referrals.void', $referral->id) }}" method="POST" class="flex items-center gap-2">
            @csrf
            <input type="text" name="reason" placeholder="Void reason (optional)"
                   class="px-3 py-2 rounded-lg border border-gray-200 dark:border-white/10 bg-white/60 dark:bg-white/5 text-sm text-gray-700 dark:text-white/70 focus:outline-none focus:ring-1 focus:ring-orange-500 w-56">
            <button type="submit" onclick="return confirm('Void this referral? Any available credit from it will be expired.')"
                    class="px-4 py-2 rounded-lg text-sm font-semibold bg-red-500 text-white hover:bg-red-600 transition">
                Void referral
            </button>
        </form>

        @if($referral->is_fraud)
        <form action="{{ route('admin.referrals.clear-fraud', $referral->id) }}" method="POST">
            @csrf
            <button type="submit" onclick="return confirm('Clear the fraud flag on this referral?')"
                    class="px-4 py-2 rounded-lg text-sm font-semibold bg-gray-100 dark:bg-white/10 text-gray-700 dark:text-white/70 hover:bg-gray-200 dark:hover:bg-white/15 transition">
                Clear fraud flag
            </button>
        </form>
        @else
        <form action="{{ route('admin.referrals.flag-fraud', $referral->id) }}" method="POST" class="flex items-center gap-2">
            @csrf
            <input type="text" name="reason" placeholder="Fraud reason (optional)"
                   class="px-3 py-2 rounded-lg border border-gray-200 dark:border-white/10 bg-white/60 dark:bg-white/5 text-sm text-gray-700 dark:text-white/70 focus:outline-none focus:ring-1 focus:ring-orange-500 w-56">
            <button type="submit" class="px-4 py-2 rounded-lg text-sm font-semibold bg-amber-500 text-white hover:bg-amber-600 transition">
                Flag as fraud
            </button>
        </form>
        @endif
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass-card animate-scale-in overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-white/10">
            <h3 class="text-xl font-semibold">Credits</h3>
            <p class="text-sm text-gray-500 dark:text-white/40 mt-0.5">{{ $referral->credits->count() }} credit row(s)</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                        <th class="pb-3 px-6 pt-3">ID</th>
                        <th class="pb-3 px-6 pt-3">Amount</th>
                        <th class="pb-3 px-6 pt-3">Remaining</th>
                        <th class="pb-3 px-6 pt-3">Status</th>
                        <th class="pb-3 px-6 pt-3">Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($referral->credits as $credit)
                    <tr class="border-b border-gray-200 dark:border-white/5">
                        <td class="py-3 px-6 text-sm text-gray-500 dark:text-white/50">#{{ $credit->id }}</td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-800 dark:text-white/80">£{{ number_format($credit->amount / 100, 2) }}</td>
                        <td class="py-3 px-6 text-sm text-gray-700 dark:text-white/70">£{{ number_format($credit->remaining / 100, 2) }}</td>
                        <td class="py-3 px-6">
                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ match($credit->status) {
                                'available' => 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400',
                                'consumed' => 'bg-blue-500/15 text-blue-600 dark:text-blue-400',
                                'expired' => 'bg-gray-500/15 text-gray-500 dark:text-white/40',
                                default => 'bg-gray-500/15 text-gray-500 dark:text-white/40',
                            } }}">{{ ucfirst($credit->status) }}</span>
                        </td>
                        <td class="py-3 px-6 text-sm text-gray-500 dark:text-white/50">{{ $credit->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="py-10 text-center text-sm text-gray-400 dark:text-white/30">No credits recorded for this referral.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="glass-card animate-scale-in overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-white/10">
            <h3 class="text-xl font-semibold">Usages</h3>
            <p class="text-sm text-gray-500 dark:text-white/40 mt-0.5">{{ $referral->usages->count() }} usage row(s)</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                        <th class="pb-3 px-6 pt-3">ID</th>
                        <th class="pb-3 px-6 pt-3">Amount</th>
                        <th class="pb-3 px-6 pt-3">Type</th>
                        <th class="pb-3 px-6 pt-3">Status</th>
                        <th class="pb-3 px-6 pt-3">Payment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($referral->usages as $usage)
                    <tr class="border-b border-gray-200 dark:border-white/5">
                        <td class="py-3 px-6 text-sm text-gray-500 dark:text-white/50">#{{ $usage->id }}</td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-800 dark:text-white/80">£{{ number_format($usage->amount / 100, 2) }}</td>
                        <td class="py-3 px-6">
                            <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium {{ $usage->type === 'invoice' ? 'bg-blue-500/10 text-blue-600 dark:text-blue-400' : 'bg-purple-500/10 text-purple-600 dark:text-purple-400' }} capitalize">{{ $usage->type ?? '—' }}</span>
                        </td>
                        <td class="py-3 px-6">
                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ match($usage->status) {
                                'used' => 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400',
                                'pending' => 'bg-amber-500/15 text-amber-600 dark:text-amber-400',
                                'released' => 'bg-gray-500/15 text-gray-500 dark:text-white/40',
                                default => 'bg-gray-500/15 text-gray-500 dark:text-white/40',
                            } }}">{{ ucfirst($usage->status) }}</span>
                        </td>
                        <td class="py-3 px-6">
                            @if($usage->payment)
                            <a href="{{ route('admin.payments.show', $usage->payment_id) }}" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">#{{ $usage->payment_id }}</a>
                            @else
                            <span class="text-xs text-gray-400 dark:text-white/30">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="py-10 text-center text-sm text-gray-400 dark:text-white/30">No usages recorded for this referral.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('page_title', 'Referrals')

@section('content')
<div class="mb-6 flex flex-wrap gap-3">
    <a href="{{ route('admin.referrals.index') }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ !request('status') && !request('fraud') ? 'bg-orange-500 text-white' : 'bg-white/60 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-white/50 hover:text-orange-500' }}">All ({{ $counts['total'] }})</a>
    <a href="{{ route('admin.referrals.index', ['status' => 'pending_verification']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request('status') === 'pending_verification' ? 'bg-orange-500 text-white' : 'bg-white/60 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-white/50 hover:text-orange-500' }}">Pending ({{ $counts['pending_verification'] }})</a>
    <a href="{{ route('admin.referrals.index', ['status' => 'rewarded_pending_hold']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request('status') === 'rewarded_pending_hold' ? 'bg-orange-500 text-white' : 'bg-white/60 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-white/50 hover:text-orange-500' }}">On hold ({{ $counts['rewarded_pending_hold'] }})</a>
    <a href="{{ route('admin.referrals.index', ['status' => 'rewarded']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request('status') === 'rewarded' ? 'bg-orange-500 text-white' : 'bg-white/60 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-white/50 hover:text-orange-500' }}">Rewarded ({{ $counts['rewarded'] }})</a>
    <a href="{{ route('admin.referrals.index', ['status' => 'expired']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request('status') === 'expired' ? 'bg-orange-500 text-white' : 'bg-white/60 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-white/50 hover:text-orange-500' }}">Expired ({{ $counts['expired'] }})</a>
    <a href="{{ route('admin.referrals.index', ['status' => 'cancelled']) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request('status') === 'cancelled' ? 'bg-orange-500 text-white' : 'bg-white/60 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-white/50 hover:text-orange-500' }}">Voided ({{ $counts['cancelled'] }})</a>
    <a href="{{ route('admin.referrals.index', ['fraud' => 1]) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ request('fraud') ? 'bg-red-500 text-white' : 'bg-white/60 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-white/50 hover:text-red-500' }}">Fraud ({{ $counts['fraud'] }})</a>
</div>

<div class="glass-card animate-scale-in overflow-hidden">
    <div class="p-6 border-b border-gray-200 dark:border-white/10 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h2 class="text-xl font-semibold">All Referrals</h2>
            <p class="text-sm text-gray-500 dark:text-white/40 mt-0.5">{{ $referrals->total() }} referral(s)</p>
        </div>
        <form method="GET" action="{{ route('admin.referrals.index') }}" class="flex flex-wrap items-center gap-2">
            @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search email or code..."
                   class="px-3 py-2 rounded-lg border border-gray-200 dark:border-white/10 bg-white/60 dark:bg-white/5 text-sm text-gray-700 dark:text-white/70 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-orange-500 w-56">
            <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 dark:bg-white/10 text-gray-700 dark:text-white/70 hover:bg-gray-200 dark:hover:bg-white/15 transition">
                Search
            </button>
            @if(request('q') || request('status') || request('fraud'))
            <a href="{{ route('admin.referrals.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-500 dark:text-white/40 hover:text-orange-500 transition">Clear</a>
            @endif
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">
                    <th class="pb-3 px-6 pt-3">ID</th>
                    <th class="pb-3 px-6 pt-3">Referrer</th>
                    <th class="pb-3 px-6 pt-3">Referred</th>
                    <th class="pb-3 px-6 pt-3">Code</th>
                    <th class="pb-3 px-6 pt-3">Reward</th>
                    <th class="pb-3 px-6 pt-3">Status</th>
                    <th class="pb-3 px-6 pt-3">Fraud</th>
                    <th class="pb-3 px-6 pt-3">Created</th>
                    <th class="pb-3 px-6 pt-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($referrals as $referral)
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
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-orange-50 dark:hover:bg-orange-500/[0.03] transition-colors duration-150">
                    <td class="py-4 px-6 text-sm text-gray-500 dark:text-white/50">#{{ $referral->id }}</td>
                    <td class="py-4 px-6">
                        @if($referral->referrerUser)
                        <div class="text-sm font-medium text-gray-800 dark:text-white/80">{{ $referral->referrerUser->name }}</div>
                        <div class="text-xs text-gray-400 dark:text-white/40">{{ $referral->referrerUser->email }}</div>
                        @else
                        <span class="text-xs text-gray-400 dark:text-white/30">Deleted user</span>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        @if($referral->referredUser)
                        <div class="text-sm text-gray-700 dark:text-white/70">{{ $referral->referredUser->name }}</div>
                        <div class="text-xs text-gray-400 dark:text-white/40">{{ $referral->referredUser->email }}</div>
                        @elseif(str_starts_with($referral->referral_code, 'ADJ-'))
                        <span class="text-xs text-gray-400 dark:text-white/30">Manual adjustment</span>
                        @else
                        <span class="text-xs text-gray-400 dark:text-white/30">—</span>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        <code class="text-xs font-mono px-1.5 py-0.5 rounded bg-gray-100 dark:bg-white/5 text-gray-700 dark:text-white/70">{{ $referral->referral_code }}</code>
                    </td>
                    <td class="py-4 px-6">
                        @if($referral->reward_amount !== null)
                        <span class="text-sm font-semibold text-purple-600 dark:text-purple-400">£{{ number_format($referral->reward_amount / 100, 2) }}</span>
                        @else
                        <span class="text-xs text-gray-400 dark:text-white/30">—</span>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $badge[1] }}">{{ $badge[0] }}</span>
                        @if($referral->status === 'rewarded_pending_hold' && $referral->hold_until)
                        <div class="text-[10px] text-gray-400 dark:text-white/30 mt-1">Unlocks {{ $referral->hold_until->format('d M Y') }}</div>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        @if($referral->is_fraud)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-500/15 text-red-500 dark:text-red-400" title="{{ $referral->fraud_reason }}">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Fraud
                        </span>
                        @else
                        <span class="text-xs text-gray-400 dark:text-white/30">—</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-sm text-gray-500 dark:text-white/50">{{ $referral->created_at->format('d M Y') }}</td>
                    <td class="py-4 px-6">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ route('admin.referrals.show', $referral->id) }}"
                               class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-blue-500/20 text-blue-600 dark:text-blue-400 text-xs font-medium hover:bg-blue-500/10 hover:border-blue-500/30 transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                View
                            </a>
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
                            <p class="text-sm font-medium text-gray-500 dark:text-white/40">No referrals found</p>
                            <p class="text-xs text-gray-400 dark:text-white/20 mt-1">Try adjusting your filters.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($referrals->hasPages())
    <div class="p-4 border-t border-gray-200 dark:border-white/10">
        {{ $referrals->links() }}
    </div>
    @endif
</div>
@endsection

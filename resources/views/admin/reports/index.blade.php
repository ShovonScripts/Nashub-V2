@extends('layouts.admin')

@section('page_title', 'Reports')

@section('content')
<div class="space-y-6">
    <div class="glass-card animate-scale-in">
        <div class="p-6 border-b border-gray-200 dark:border-white/10">
            <h2 class="text-xl font-semibold">Reporting</h2>
            <p class="text-sm text-gray-500 dark:text-white/50 mt-1">View key metrics for a date range.</p>
        </div>
        <div class="p-6">
            <form method="GET" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1">From</label>
                    <input type="date" name="from" value="{{ $start->format('Y-m-d') }}" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-white/50 mb-1">To</label>
                    <input type="date" name="to" value="{{ $end->format('Y-m-d') }}" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                </div>
                <button type="submit" class="btn-primary text-sm px-4 py-2">Generate</button>
                <a href="{{ route('admin.reports.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition flex items-center gap-1.5 self-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export CSV
                </a>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="glass-card p-5">
            <p class="text-xs text-gray-500 dark:text-white/50 uppercase tracking-wider">New Users</p>
            <p class="text-2xl font-bold text-indigo-400 mt-1">{{ $newUsers }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-xs text-gray-500 dark:text-white/50 uppercase tracking-wider">New Profiles</p>
            <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $newProfiles }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-xs text-gray-500 dark:text-white/50 uppercase tracking-wider">Applications</p>
            <p class="text-2xl font-bold text-amber-400 mt-1">{{ $newApplications }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-xs text-gray-500 dark:text-white/50 uppercase tracking-wider">Support Tickets</p>
            <p class="text-2xl font-bold text-blue-400 mt-1">{{ $newTickets }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-xs text-gray-500 dark:text-white/50 uppercase tracking-wider">Transactions</p>
            <p class="text-2xl font-bold text-purple-400 mt-1">{{ $newPayments }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-xs text-gray-500 dark:text-white/50 uppercase tracking-wider">Revenue</p>
            <p class="text-2xl font-bold text-pink-400 mt-1">£{{ number_format($revenueInCents / 100, 2) }}</p>
        </div>
    </div>

    <div class="glass-card p-6">
        <h3 class="text-lg font-semibold mb-4">Top Paying Users</h3>
        @if($topUsers->count())
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                        <th class="pb-3 px-4 font-medium">Name</th>
                        <th class="pb-3 px-4 font-medium">Email</th>
                        <th class="pb-3 px-4 font-medium">Payments</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topUsers as $u)
                    <tr class="border-b border-gray-200 dark:border-white/5">
                        <td class="py-3 px-4">{{ $u->name }}</td>
                        <td class="py-3 px-4 text-gray-600 dark:text-white/60">{{ $u->email }}</td>
                        <td class="py-3 px-4 font-semibold">{{ $u->payments_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-400 dark:text-white/30 text-sm">No data for this period.</p>
        @endif
    </div>
</div>
@endsection

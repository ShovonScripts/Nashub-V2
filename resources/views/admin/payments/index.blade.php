@extends('layouts.admin')

@section('page_title', 'Payments')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="glass-card p-6 animate-slide-up stagger-1" style="opacity: 0;">
            <p class="text-sm text-gray-500 dark:text-white/50">Total Revenue</p>
            <p class="text-3xl font-bold text-green-400 mt-1">£{{ number_format($totalRevenue / 100, 2) }}</p>
        </div>
        <div class="glass-card p-6 animate-slide-up stagger-2" style="opacity: 0;">
            <p class="text-sm text-gray-500 dark:text-white/50">This Month</p>
            <p class="text-3xl font-bold text-indigo-400 mt-1">£{{ number_format($monthlyRevenue / 100, 2) }}</p>
        </div>
    </div>

    <div class="glass-card animate-scale-in">
        <div class="p-6 border-b border-gray-200 dark:border-white/10">
            <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
                <h2 class="text-xl font-semibold">All Payments</h2>
                <a href="{{ route('admin.payments.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    CSV
                </a>
            </div>
            <form method="GET" class="mt-4 flex flex-wrap gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search invoice, name, email..." class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white w-full sm:w-64">
                <select name="type" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                    <option value="">All types</option>
                    <option value="setup_fee" {{ request('type') === 'setup_fee' ? 'selected' : '' }}>Setup Fee</option>
                    <option value="maintenance" {{ request('type') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="additional_update" {{ request('type') === 'additional_update' ? 'selected' : '' }}>Additional Update</option>
                </select>
                <select name="status" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                    <option value="">All statuses</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
                <button type="submit" class="btn-primary text-sm px-4 py-2">Filter</button>
                @if(request()->anyFilled(['search', 'type', 'status']))
                    <a href="{{ route('admin.payments.index') }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition self-center">Clear</a>
                @endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                        <th class="pb-3 px-6 font-medium">Invoice</th>
                        <th class="pb-3 px-6 font-medium">User</th>
                        <th class="pb-3 px-6 font-medium">Type</th>
                        <th class="pb-3 px-6 font-medium">Amount</th>
                        <th class="pb-3 px-6 font-medium">Status</th>
                        <th class="pb-3 px-6 font-medium">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                        <td class="py-4 px-6">
                            @if($payment->invoice_number)
                            <span class="font-mono text-sm text-orange-400">{{ $payment->invoice_number }}</span>
                            @else
                            <span class="text-gray-400 dark:text-white/30 text-sm">—</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">{{ $payment->user->name }}</td>
                        <td class="py-4 px-6 capitalize">{{ str_replace('_', ' ', $payment->type) }}</td>
                        <td class="py-4 px-6 font-semibold">{{ $payment->getFormattedAmount() }}</td>
                        <td class="py-4 px-6">
                            <span class="px-3 py-1 rounded-full text-xs
                                @if($payment->status === 'completed') bg-green-500/20 text-green-400
                                @elseif($payment->status === 'pending') bg-yellow-500/20 text-yellow-400
                                @elseif($payment->status === 'failed') bg-red-500/20 text-red-400
                                @else bg-gray-500/20 text-gray-400 @endif">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $payment->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
        <div class="p-6">
            {{ $payments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

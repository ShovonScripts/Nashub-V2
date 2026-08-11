@extends('layouts.admin')

@section('page_title', 'Admin Dashboard')

@section('content')
<div class="space-y-6" x-data="dashboardCharts()" x-init="initCharts()">
    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="glass-card p-5 animate-slide-up stagger-1" style="opacity: 0;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 dark:text-white/50 font-medium uppercase tracking-wider">Total Users</p>
                    <p class="text-2xl font-bold text-indigo-400 mt-1.5">{{ $totalUsers }}</p>
                    <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">All registered users</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card p-5 animate-slide-up stagger-2" style="opacity: 0;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 dark:text-white/50 font-medium uppercase tracking-wider">Active Portfolios</p>
                    <p class="text-2xl font-bold text-emerald-400 mt-1.5">{{ $activePortfolios }}</p>
                    <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">{{ $draftPortfolios }} draft / {{ $suspendedPortfolios }} suspended</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-green-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card p-5 animate-slide-up stagger-3" style="opacity: 0;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 dark:text-white/50 font-medium uppercase tracking-wider">Applications</p>
                    <p class="text-2xl font-bold text-amber-400 mt-1.5">{{ $totalApplications }}</p>
                    <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">{{ $pendingApplications }} pending / {{ $revisionRequested }} revisions</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card p-5 animate-slide-up stagger-4" style="opacity: 0;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 dark:text-white/50 font-medium uppercase tracking-wider">Revenue</p>
                    <p class="text-2xl font-bold text-pink-400 mt-1.5">£{{ number_format($monthlyRevenue / 100, 2) }}</p>
                    <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">This month / Total: £{{ number_format($totalRevenue / 100, 2) }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card p-5 animate-slide-up stagger-5" style="opacity: 0;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 dark:text-white/50 font-medium uppercase tracking-wider">Open Tickets</p>
                    <p class="text-2xl font-bold text-blue-400 mt-1.5">{{ $openTickets }}</p>
                    <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">{{ $resolvedTickets }} resolved/closed</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8M8 14h5M9 3h6a2 2 0 012 2v1h1a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h1V5a2 2 0 012-2z"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card p-5 animate-slide-up stagger-6" style="opacity: 0;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 dark:text-white/50 font-medium uppercase tracking-wider">Update Requests</p>
                    <p class="text-2xl font-bold text-yellow-400 mt-1.5">{{ $pendingUpdateRequests }}</p>
                    <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">Pending review</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-yellow-500/20 to-amber-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card p-5 animate-slide-up stagger-7" style="opacity: 0;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 dark:text-white/50 font-medium uppercase tracking-wider">Add-on Purchases</p>
                    <p class="text-2xl font-bold text-purple-400 mt-1.5">{{ $totalAddonPurchases }}</p>
                    <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">Total purchases</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-purple-500/20 to-violet-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </div>
            </div>
        </div>
        <div class="glass-card p-5 animate-slide-up stagger-8" style="opacity: 0;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 dark:text-white/50 font-medium uppercase tracking-wider">Blog Posts</p>
                    <p class="text-2xl font-bold text-sky-400 mt-1.5">{{ $totalBlogPosts }}</p>
                    <p class="text-[10px] text-gray-400 dark:text-white/30 mt-1">Published articles</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sky-500/20 to-blue-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row 1 --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="glass-card p-6 animate-slide-up stagger-2" style="opacity: 0;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold">Monthly Revenue</h2>
                    <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5">Last 12 months (in pence)</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                    <span class="text-xs text-gray-500 dark:text-white/40">Revenue</span>
                </div>
            </div>
            <div class="relative" style="height: 260px;">
                <canvas x-ref="revenueChart"></canvas>
            </div>
        </div>
        <div class="glass-card p-6 animate-slide-up stagger-3" style="opacity: 0;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold">Application Status</h2>
                    <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5">Distribution across all applications</p>
                </div>
            </div>
            <div class="relative flex items-center justify-center" style="height: 260px;">
                <canvas x-ref="appStatusChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Charts Row 2 --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="glass-card p-6 animate-slide-up stagger-4" style="opacity: 0;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold">User Growth</h2>
                    <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5">New users per month</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-orange-400"></span>
                    <span class="text-xs text-gray-500 dark:text-white/40">New Users</span>
                </div>
            </div>
            <div class="relative" style="height: 260px;">
                <canvas x-ref="userGrowthChart"></canvas>
            </div>
        </div>
        <div class="glass-card p-6 animate-slide-up stagger-5" style="opacity: 0;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold">Payment Types</h2>
                    <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5">Transaction type breakdown</p>
                </div>
            </div>
            <div class="relative flex items-center justify-center" style="height: 260px;">
                <canvas x-ref="paymentTypeChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="glass-card p-6 animate-slide-up stagger-6" style="opacity: 0;">
            <div class="flex justify-between items-center mb-5">
                <div>
                    <h2 class="text-lg font-semibold">Recent Applications</h2>
                    <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5">Latest submissions</p>
                </div>
                <a href="{{ route('admin.applications.index') }}" class="text-xs text-orange-400 hover:underline font-medium">View All</a>
            </div>
            @if($recentApplications->count() > 0)
            <div class="space-y-2.5">
                @foreach($recentApplications as $app)
                <div class="flex items-center justify-between p-3 glass rounded-xl hover:bg-orange-50/50 dark:hover:bg-white/[0.02] transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-500/20 to-amber-500/20 flex items-center justify-center text-xs font-bold text-orange-400 flex-shrink-0">
                            {{ substr($app->user->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-sm truncate">{{ $app->user->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-white/40">{{ $app->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold whitespace-nowrap ml-3
                        @if($app->status === 'published') bg-emerald-500/15 text-emerald-500
                        @elseif($app->status === 'approved') bg-blue-500/15 text-blue-500
                        @elseif($app->status === 'submitted') bg-amber-500/15 text-amber-500
                        @elseif($app->status === 'revision_requested') bg-purple-500/15 text-purple-500
                        @else bg-red-500/15 text-red-500 @endif">
                        {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                    </span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 dark:text-white/50 text-center py-10 text-sm">No applications yet.</p>
            @endif
        </div>

        <div class="glass-card p-6 animate-slide-up stagger-7" style="opacity: 0;">
            <div class="flex justify-between items-center mb-5">
                <div>
                    <h2 class="text-lg font-semibold">Recent Payments</h2>
                    <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5">Latest transactions</p>
                </div>
                <a href="{{ route('admin.payments.index') }}" class="text-xs text-orange-400 hover:underline font-medium">View All</a>
            </div>
            @if($recentPayments->count() > 0)
            <div class="space-y-2.5">
                @foreach($recentPayments as $payment)
                <div class="flex items-center justify-between p-3 glass rounded-xl hover:bg-orange-50/50 dark:hover:bg-white/[0.02] transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center text-xs font-bold text-pink-400 flex-shrink-0">
                            {{ substr($payment->user->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-sm truncate">{{ $payment->user->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-white/40 capitalize">{{ str_replace('_', ' ', $payment->type) }}</p>
                        </div>
                    </div>
                    <div class="text-right ml-3">
                        <p class="font-semibold text-sm">{{ $payment->getFormattedAmount() }}</p>
                        <span class="text-[10px] font-medium
                            @if($payment->status === 'completed') text-emerald-400
                            @else text-amber-400 @endif">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 dark:text-white/50 text-center py-10 text-sm">No payments yet.</p>
            @endif
        </div>
    </div>

    {{-- Recent Support Tickets --}}
    <div class="glass-card p-6 animate-slide-up stagger-8" style="opacity: 0;">
        <div class="flex justify-between items-center mb-5">
            <div>
                <h2 class="text-lg font-semibold">Recent Support Tickets</h2>
                <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5">Latest conversations</p>
            </div>
            <a href="{{ route('admin.support-tokens.index') }}" class="text-xs text-orange-400 hover:underline font-medium">View All</a>
        </div>
        @if($recentTickets->count() > 0)
        <div class="space-y-2.5">
            @foreach($recentTickets as $ticket)
            <a href="{{ route('admin.support-tokens.show', $ticket) }}" class="flex items-center justify-between p-3 glass rounded-xl hover:bg-orange-50/50 dark:hover:bg-white/[0.02] transition group">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center text-xs font-bold text-blue-400 flex-shrink-0">
                        {{ substr($ticket->user->name, 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-medium text-sm truncate group-hover:text-orange-500 transition">{{ $ticket->subject }}</p>
                        <p class="text-xs text-gray-500 dark:text-white/40 truncate">{{ $ticket->user->name }} &middot; {{ $ticket->token_number }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0 ml-3">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold
                        @if($ticket->status === 'open') bg-blue-500/15 text-blue-500
                        @elseif($ticket->status === 'in_progress') bg-amber-500/15 text-amber-500
                        @elseif($ticket->status === 'resolved') bg-emerald-500/15 text-emerald-500
                        @else bg-gray-500/15 text-gray-500 @endif">
                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                    </span>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <a href="{{ route('admin.support-tokens.index') }}" class="block text-gray-500 dark:text-white/50 text-center py-10 text-sm hover:text-orange-400 transition">No support tickets yet. View all tickets →</a>
        @endif
    </div>

    {{-- Alert Banners --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 animate-slide-up" style="opacity: 0;">
        @if($pendingUpdateRequests > 0)
        <div class="glass bg-gradient-to-r from-yellow-500/10 to-amber-500/5 border border-yellow-500/20 p-5 rounded-2xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-yellow-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-yellow-400">Pending Update Requests</h3>
                        <p class="text-xs text-yellow-300/70 mt-0.5">{{ $pendingUpdateRequests }} request(s) need your review</p>
                    </div>
                </div>
                <a href="{{ route('admin.update-requests.index') }}" class="text-xs px-3 py-1.5 rounded-lg bg-yellow-500/20 text-yellow-400 hover:bg-yellow-500/30 transition font-medium">Review</a>
            </div>
        </div>
        @endif

        @if($revisionRequested > 0)
        <div class="glass bg-gradient-to-r from-purple-500/10 to-violet-500/5 border border-purple-500/20 p-5 rounded-2xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-purple-400">Awaiting Resubmission</h3>
                        <p class="text-xs text-purple-300/70 mt-0.5">{{ $revisionRequested }} application(s) need user resubmission</p>
                    </div>
                </div>
                <a href="{{ route('admin.applications.index') }}" class="text-xs px-3 py-1.5 rounded-lg bg-purple-500/20 text-purple-400 hover:bg-purple-500/30 transition font-medium">View</a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" nonce="{{ $cspNonce }}"></script>
<script nonce="{{ $cspNonce }}">
function dashboardCharts() {
    return {
        charts: [],
        initCharts() {
            this.$nextTick(() => {
                this.initRevenueChart();
                this.initAppStatusChart();
                this.initUserGrowthChart();
                this.initPaymentTypeChart();
            });
        },
        get textColor() {
            return document.documentElement.classList.contains('dark') ? '#e5e7eb' : '#4b5563';
        },
        get gridColor() {
            return document.documentElement.classList.contains('dark') ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
        },
        initRevenueChart() {
            const ctx = this.$refs.revenueChart?.getContext('2d');
            if (!ctx) return;
            const chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        label: 'Revenue (pence)',
                        data: @json($monthlyRevenueData),
                        backgroundColor: 'rgba(52, 211, 153, 0.3)',
                        borderColor: '#34d399',
                        borderWidth: 2,
                        borderRadius: 6,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        x: {
                            ticks: { color: this.textColor, font: { size: 10 }, maxRotation: 45 },
                            grid: { color: this.gridColor },
                        },
                        y: {
                            ticks: { color: this.textColor, font: { size: 10 } },
                            grid: { color: this.gridColor },
                            beginAtZero: true,
                        }
                    }
                }
            });
            this.charts.push(chart);
        },
        initAppStatusChart() {
            const ctx = this.$refs.appStatusChart?.getContext('2d');
            if (!ctx) return;
            const statusLabels = { 'submitted': 'Submitted', 'approved': 'Approved', 'published': 'Published', 'rejected': 'Rejected', 'revision_requested': 'Revision', 'under_review': 'Under Review' };
            const statusColors = { 'submitted': '#f59e0b', 'approved': '#3b82f6', 'published': '#10b981', 'rejected': '#ef4444', 'revision_requested': '#a855f7', 'under_review': '#06b6d4' };
            const labels = Object.keys(@json($appStatusCounts));
            const data = Object.values(@json($appStatusCounts));
            const colors = labels.map(l => statusColors[l] || '#6b7280');
            const displayLabels = labels.map(l => statusLabels[l] || l);
            const chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: displayLabels,
                    datasets: [{
                        data: data,
                        backgroundColor: colors.map(c => c + '33'),
                        borderColor: colors,
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: { color: this.textColor, font: { size: 11 }, padding: 12, usePointStyle: true, pointStyleWidth: 8 },
                        }
                    }
                }
            });
            this.charts.push(chart);
        },
        initUserGrowthChart() {
            const ctx = this.$refs.userGrowthChart?.getContext('2d');
            if (!ctx) return;
            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        label: 'New Users',
                        data: @json($monthlyUsersData),
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#f97316',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        x: {
                            ticks: { color: this.textColor, font: { size: 10 }, maxRotation: 45 },
                            grid: { color: this.gridColor },
                        },
                        y: {
                            ticks: { color: this.textColor, font: { size: 10 } },
                            grid: { color: this.gridColor },
                            beginAtZero: true,
                            precision: 0,
                        }
                    }
                }
            });
            this.charts.push(chart);
        },
        initPaymentTypeChart() {
            const ctx = this.$refs.paymentTypeChart?.getContext('2d');
            if (!ctx) return;
            const typeColors = { 'subscription': '#f97316', 'setup_fee': '#a855f7', 'addon_purchase': '#06b6d4', 'update': '#f59e0b', 'domain': '#10b981' };
            const labels = Object.keys(@json($paymentTypeCounts));
            const data = Object.values(@json($paymentTypeCounts));
            const colors = labels.map(l => typeColors[l] || '#6b7280');
            const chart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: labels.map(l => l.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase())),
                    datasets: [{
                        data: data,
                        backgroundColor: colors.map(c => c + '33'),
                        borderColor: colors,
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: { color: this.textColor, font: { size: 11 }, padding: 12, usePointStyle: true, pointStyleWidth: 8 },
                        }
                    }
                }
            });
            this.charts.push(chart);
        },
    };
}
</script>
@endpush
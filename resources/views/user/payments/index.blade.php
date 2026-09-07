@extends('layouts.user')

@section('page_title', 'Payments')

@section('content')
@php $subPricing = pricing('subdomain'); $customPricing = pricing('custom_domain'); @endphp
<div class="space-y-6" x-data="{ payShowGuide: false }">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-2">
        <h1 class="text-lg sm:text-2xl font-bold truncate">Payments & Billing</h1>
        <button @click="payShowGuide = !payShowGuide" class="btn-secondary text-sm px-4 py-2 whitespace-nowrap flex items-center gap-2 group flex-shrink-0">
            <svg class="w-4 h-4 group-hover:scale-110 transition-transform" :class="payShowGuide ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            How It Works
        </button>
    </div>

    {{-- Guidance Panel --}}
    <div x-show="payShowGuide" x-collapse class="glass-card p-5 sm:p-6">
        <div class="space-y-5 text-sm leading-relaxed">
            <p class="text-gray-500 dark:text-white/50 text-xs font-semibold uppercase tracking-wider">Payments Guide</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                    <p class="font-semibold text-blue-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Payment Types
                    </p>
                    <ul class="mt-2 space-y-1.5 text-gray-600 dark:text-white/60">
                        <li><strong>Setup Fee</strong> — One-time payment when you first order your portfolio</li>
                        <li><strong>Maintenance</strong> — Keeps your portfolio online. First 3 months free, then charged periodically</li>
                        <li><strong>Additional Update</strong> — Extra update beyond your free monthly allowance</li>
                    </ul>
                </div>
                <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                    <p class="font-semibold text-green-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Important Info
                    </p>
                    <ul class="mt-2 space-y-1.5 text-gray-600 dark:text-white/60">
                        <li>Use your invoice number for records or accounting</li>
                        <li>Pending payments may take a few minutes to process</li>
                        <li>Cancel subscription anytime — portfolio stays active until billing period ends</li>
                        <li>Subdomain: £{{ number_format($subPricing['maintenance_fee'] / 100, 0) }}/year (just £{{ number_format($subPricing['per_month_equivalent'] / 100, 0) }}/month) after 3 months free</li>
                        <li>Custom domain: £{{ number_format($customPricing['maintenance_fee'] / 100, 0) }}/month or £{{ number_format($customPricing['maintenance_fee_yearly'] / 100, 0) }}/year after 3 months free</li>
                        <li>All payments are processed securely through Stripe</li>
                    </ul>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                <p class="font-semibold text-gray-400 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    Payment Tips
                </p>
                <p class="text-gray-600 dark:text-white/60 mt-2">• Keep a copy of your invoice number for your records<br>• Set a reminder for when your 3-month free hosting expires<br>• Your portfolio stays live as long as your subscription is active<br>• Contact support if you need to change your billing details</p>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium">Total Payments</p>
            <p class="text-xl sm:text-2xl font-bold mt-1">{{ $totalPayments }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium">Total Spent</p>
            <p class="text-xl sm:text-2xl font-bold mt-1">£{{ number_format($totalSpent / 100, 2) }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium">Last Payment</p>
            <p class="text-xl sm:text-2xl font-bold mt-1">{{ $lastPayment?->created_at?->format('d M') ?? '—' }}</p>
        </div>
        <div class="glass-card p-4 sm:p-5">
            <p class="text-xs text-gray-500 dark:text-white/40 uppercase tracking-wider font-medium">Status</p>
            <p class="text-xl sm:text-2xl font-bold mt-1">
                @if($subscription && $subscription->active())
                <span class="text-green-400">Active</span>
                @elseif($subscription && $subscription->onGracePeriod())
                <span class="text-yellow-400">Grace</span>
                @else
                <span class="text-gray-400">N/A</span>
                @endif
            </p>
        </div>
    </div>

    {{-- Current Plan & Next Payment --}}
    @if($profile && $profile->domain_type)
    @php $planPricing = $pricing[$profile->domain_type] ?? null @endphp
    <div class="glass-card p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <h2 class="text-lg sm:text-xl font-semibold capitalize">{{ str_replace('_', ' ', $profile->domain_type) }} Plan</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/20 text-green-400">Active</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-x-6 gap-y-1.5 text-sm">
                    <div>
                        <span class="text-gray-500 dark:text-white/40">Portfolio URL</span>
                        <p class="font-medium">{{ $profile->portfolio_url ?? '—' }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-white/40">Setup Fee</span>
                        <p class="font-medium">£{{ number_format(($planPricing['setup_fee'] ?? 0) / 100, 2) }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-white/40">Maintenance</span>
                        <p class="font-medium">
                            @if(($planPricing['maintenance_period'] ?? 'year') === 'year')
                                £{{ number_format(($planPricing['maintenance_fee'] ?? 0) / 100, 2) }}/year
                                @if(isset($planPricing['per_month_equivalent']))
                                    <span class="text-xs text-green-400">(just £1/month)</span>
                                @endif
                            @else
                                £{{ number_format(($planPricing['maintenance_fee'] ?? 0) / 100, 2) }}/month
                                @if(isset($planPricing['maintenance_fee_yearly']))
                                    <span class="text-xs text-green-400">or £{{ number_format($planPricing['maintenance_fee_yearly'] / 100, 2) }}/year</span>
                                @endif
                            @endif
                        </p>
                    </div>
                    @if($nextPayment)
                    <div>
                        <span class="text-gray-500 dark:text-white/40">Next Payment Due</span>
                        <p class="font-medium">{{ $nextPayment->format('d M Y') }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-white/40">Amount</span>
                        <p class="font-medium">£{{ number_format(($nextPaymentAmount ?? 0) / 100, 2) }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-white/40">Days Left</span>
                        <p class="font-medium">@if($daysLeft > 0){{ $daysLeft }} days
@elseif($daysLeft === 0)Due today
@elseif($daysLeft !== null)Overdue @else — @endif</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Subscription Card --}}
    @if($subscription)
    <div class="glass-card p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <h2 class="text-lg sm:text-xl font-semibold">Subscription</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                        @if($subscription->active()) bg-green-500/20 text-green-400
                        @elseif($subscription->onGracePeriod()) bg-yellow-500/20 text-yellow-400
                        @else bg-red-500/20 text-red-400 @endif">
                        {{ $subscription->active() ? 'Active' : ($subscription->onGracePeriod() ? 'Grace Period' : 'Cancelled') }}
                    </span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-x-6 gap-y-1.5 text-sm">
                    <div>
                        <span class="text-gray-500 dark:text-white/40">Plan</span>
                        <p class="font-medium">{{ $subscriptionLabel ?? str_replace('_', ' ', $subscription->stripe_price) }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-white/40">Created</span>
                        <p class="font-medium">{{ $subscription->created_at->format('d M Y') }}</p>
                    </div>
                    @if($subscription->ends_at)
                    <div>
                        <span class="text-gray-500 dark:text-white/40">Ends</span>
                        <p class="font-medium">{{ $subscription->ends_at->format('d M Y') }}</p>
                    </div>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if($subscription->onGracePeriod())
                <form action="{{ route('user.payments.subscription.resume') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf
                    <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary text-sm px-4 py-2">
                        <span x-show="!submitting">Resume</span>
                        <span x-show="submitting" class="inline-flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            Processing...
                        </span>
                    </button>
                </form>
                @endif
                @if($subscription->active())
                <form action="{{ route('user.payments.subscription.cancel') }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your subscription?')" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf
                    <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="px-4 py-3 text-red-400 hover:text-red-300 text-sm font-medium">
                        <span x-show="!submitting">Cancel</span>
                        <span x-show="submitting" class="inline-flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            Processing...
                        </span>
                    </button>
                </form>
                @endif
                @if($portalUrl)
<a href="{{ $portalUrl }}" class="btn-secondary text-sm px-4 py-2" target="_blank" rel="noopener noreferrer">Manage Billing</a>
                @endif
            </div>
        </div>
    </div>
    @else
    <div class="glass-card p-5 sm:p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg sm:text-xl font-semibold">Subscription</h2>
                <p class="text-sm text-gray-500 dark:text-white/50 mt-1">Your first 3 months of hosting are free — no subscription needed yet. After that, you will be able to set up maintenance payments.</p>
            </div>
            @if($portalUrl)
            <a href="{{ $portalUrl }}" class="btn-secondary text-sm px-4 py-2" target="_blank" rel="noopener noreferrer">Manage Billing</a>
            @endif
        </div>
    </div>
    @endif

    {{-- Payment History --}}
    <div class="glass-card">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-white/10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h2 class="text-lg sm:text-xl font-semibold">Payment History</h2>
                <form method="GET" action="{{ route('user.payments.index') }}" x-data @change.debounce.400ms="$el.submit()" class="flex flex-wrap items-center gap-2">
                    <select name="type" class="text-sm bg-transparent border border-gray-200 dark:border-white/10 rounded-xl px-3 py-3 text-gray-700 dark:text-white/70">
                        <option value="">All Types</option>
                        <option value="setup_fee" @selected($typeFilter === 'setup_fee')>Setup Fee</option>
                        <option value="maintenance" @selected($typeFilter === 'maintenance')>Maintenance</option>
                        <option value="additional_update" @selected($typeFilter === 'additional_update')>Additional Update</option>
                        <option value="addon_purchase" @selected($typeFilter === 'addon_purchase')>Add-on Purchase</option>
                    </select>
                    <select name="status" class="text-sm bg-transparent border border-gray-200 dark:border-white/10 rounded-xl px-3 py-3 text-gray-700 dark:text-white/70">
                        <option value="">All Statuses</option>
                        <option value="completed" @selected($statusFilter === 'completed')>Completed</option>
                        <option value="pending" @selected($statusFilter === 'pending')>Pending</option>
                        <option value="failed" @selected($statusFilter === 'failed')>Failed</option>
                    </select>
                    @if($typeFilter || $statusFilter)
                    <a href="{{ route('user.payments.index') }}" class="text-sm text-orange-400 hover:underline">Clear</a>
                    @endif
                </form>
            </div>
        </div>

        @if($payments->count() > 0)
        {{-- Desktop Table --}}
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                        <th class="p-4 sm:px-6 font-medium">Invoice</th>
                        <th class="p-4 sm:px-6 font-medium">Type</th>
                        <th class="p-4 sm:px-6 font-medium">Plan</th>
                        <th class="p-4 sm:px-6 font-medium">Amount</th>
                        <th class="p-4 sm:px-6 font-medium">Status</th>
                        <th class="p-4 sm:px-6 font-medium">Date</th>
                        <th class="p-4 sm:px-6 font-medium"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-50 dark:hover:bg-white/5 transition">
                        <td class="p-4 sm:px-6">
                            @if($payment->invoice_number)
                            <span class="font-mono text-sm text-orange-400">{{ $payment->invoice_number }}</span>
                            @else
                            <span class="text-gray-400 dark:text-white/30 text-sm">&mdash;</span>
                            @endif
                        </td>
                        <td class="p-4 sm:px-6 capitalize text-sm">{{ str_replace('_', ' ', $payment->type) }}</td>
                        <td class="p-4 sm:px-6 text-sm">{{ $payment->plan_type ? ucfirst(str_replace('_', ' ', $payment->plan_type)) : '—' }}</td>
                        <td class="p-4 sm:px-6 font-semibold text-sm">{{ $payment->getFormattedAmount() }}</td>
                        <td class="p-4 sm:px-6">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($payment->status === 'completed') bg-green-500/20 text-green-400
                                @elseif($payment->status === 'pending') bg-yellow-500/20 text-yellow-400
                                @elseif($payment->status === 'failed') bg-red-500/20 text-red-400
                                @else bg-gray-500/20 text-gray-400 @endif">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="p-4 sm:px-6 text-gray-600 dark:text-white/60 text-sm">{{ $payment->created_at->format('d M Y') }}</td>
                        <td class="p-4 sm:px-6">
                            @if($payment->status === 'completed')
                            <a href="{{ route('user.payments.invoice', $payment->id) }}" class="text-xs text-orange-400 hover:underline whitespace-nowrap">PDF</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="sm:hidden p-4 space-y-3">
            @foreach($payments as $payment)
            <div class="glass rounded-2xl p-4">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        @if($payment->invoice_number)
                        <span class="font-mono text-xs text-orange-400">{{ $payment->invoice_number }}</span>
                        @endif
                        <p class="capitalize text-sm font-medium mt-0.5">{{ str_replace('_', ' ', $payment->type) }}</p>
                        @if($payment->plan_type)
                        <p class="text-xs text-gray-500 dark:text-white/50 mt-0.5">{{ ucfirst(str_replace('_', ' ', $payment->plan_type)) }}</p>
                        @endif
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        @if($payment->status === 'completed') bg-green-500/20 text-green-400
                        @elseif($payment->status === 'pending') bg-yellow-500/20 text-yellow-400
                        @elseif($payment->status === 'failed') bg-red-500/20 text-red-400
                        @else bg-gray-500/20 text-gray-400 @endif">
                        {{ ucfirst($payment->status) }}
                    </span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-gray-200 dark:border-white/5">
                    <span class="font-semibold text-sm">{{ $payment->getFormattedAmount() }}</span>
                    <div class="flex items-center gap-2">
                        @if($payment->status === 'completed')
                        <a href="{{ route('user.payments.invoice', $payment->id) }}" class="text-xs text-orange-400 hover:underline">PDF</a>
                        @endif
                        <span class="text-xs text-gray-500 dark:text-white/50">{{ $payment->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="p-4 sm:px-6 border-t border-gray-200 dark:border-white/10">
            {{ $payments->appends(request()->query())->links() }}
        </div>
        @else
        <div class="p-12 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-400 dark:text-white/20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            <p class="text-gray-500 dark:text-white/50">
                @if($typeFilter || $statusFilter)
                No payments match your filters.
                @else
                No payments yet.
                @endif
            </p>
            @if($typeFilter || $statusFilter)
            <a href="{{ route('user.payments.index') }}" class="text-sm text-orange-400 hover:underline mt-2 inline-block">Clear filters</a>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
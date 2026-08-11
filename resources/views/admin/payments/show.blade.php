@extends('layouts.admin')

@section('page_title', 'Payment Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-8 animate-scale-in">
        <h2 class="text-2xl font-bold mb-6">Payment Details</h2>

        <div class="space-y-4">
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Invoice</span>
                <span class="font-mono text-orange-400">{{ $payment->invoice_number ?? '—' }}</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">User</span>
                <span>{{ $payment->user->name }}</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Type</span>
                <span class="capitalize">{{ str_replace('_', ' ', $payment->type) }}</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Amount</span>
                <span class="text-xl font-bold text-gradient-indigo">{{ $payment->getFormattedAmount() }}</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Status</span>
                <span class="px-3 py-1 rounded-full text-sm
                    @if($payment->status === 'completed') bg-green-500/20 text-green-400
                    @elseif($payment->status === 'pending') bg-yellow-500/20 text-yellow-400
                    @elseif($payment->status === 'failed') bg-red-500/20 text-red-400
                    @else bg-gray-500/20 text-gray-400 @endif">
                    {{ ucfirst($payment->status) }}
                </span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Date</span>
                <span>{{ $payment->created_at->format('d M Y H:i') }}</span>
            </div>
            @if($payment->stripe_payment_intent_id)
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Stripe ID</span>
                <span class="text-xs font-mono text-gray-500 dark:text-white/40">{{ $payment->stripe_payment_intent_id }}</span>
            </div>
            @endif
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.payments.index') }}" class="text-indigo-400 hover:underline flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Back to Payments
            </a>
        </div>
    </div>
</div>
@endsection

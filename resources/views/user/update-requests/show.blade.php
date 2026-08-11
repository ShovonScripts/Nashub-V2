@extends('layouts.user')

@section('page_title', 'Update Request Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-5 sm:p-8 animate-scale-in">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg sm:text-2xl font-bold">Update Request Details</h2>
                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">{{ $request->description ? Str::limit($request->description, 60) : '' }}</p>
            </div>
            <span class="px-3 py-1.5 rounded-full text-xs font-semibold
                @if($request->status === 'completed') bg-green-500/20 text-green-400 border border-green-500/30
                @elseif($request->status === 'in_progress') bg-blue-500/20 text-blue-400 border border-blue-500/30
                @elseif($request->status === 'pending') bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                @else bg-red-500/20 text-red-400 border border-red-500/30 @endif">
                {{ ucfirst(str_replace('_', ' ', $request->status)) }}
            </span>
        </div>

        <div class="space-y-4">
            <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-white/10">
                <span class="text-sm text-gray-500 dark:text-white/40">Type</span>
                <span class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $request->request_type) }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-white/10">
                <span class="text-sm text-gray-500 dark:text-white/40">Submitted</span>
                <span class="text-sm font-medium">{{ $request->created_at->format('d M Y, h:i A') }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-white/10">
                <span class="text-sm text-gray-500 dark:text-white/40">Reviewed</span>
                <span class="text-sm font-medium">{{ $request->admin_notes ? 'Reviewed' : 'Pending' }}</span>
            </div>
        </div>

        @if($request->description)
        <div class="mt-5 glass rounded-xl p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-white/40 mb-2">Description</p>
            <p class="text-sm text-gray-700 dark:text-white/70 leading-relaxed">{{ $request->description }}</p>
        </div>
        @endif

        @if($request->admin_notes)
        <div class="mt-4 glass rounded-xl p-4
            @if($request->status === 'rejected') bg-red-500/10 border border-red-500/20
            @else bg-blue-500/10 border border-blue-500/20 @endif">
            <p class="text-xs font-medium uppercase tracking-wider mb-2
                @if($request->status === 'rejected') text-red-400
                @else text-blue-400 @endif">
                Admin Notes
            </p>
            <p class="text-sm text-gray-700 dark:text-white/70 leading-relaxed">{{ $request->admin_notes }}</p>
        </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('user.update-requests.index') }}" class="text-sm text-orange-400 hover:text-orange-300 hover:underline font-medium transition flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Update Requests
            </a>
        </div>
    </div>
</div>
@endsection
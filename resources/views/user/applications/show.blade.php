@extends('layouts.user')

@section('page_title', 'Application Details')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    {{-- Celebration Card for Live Portfolios --}}
    @if($application->status === 'published' && $application->profile?->portfolio_url)
    <div class="glass-card p-6 sm:p-8 animate-scale-in text-center border-green-500/30 bg-gradient-to-br from-green-500/10 to-transparent">
        <div class="w-16 h-16 rounded-full bg-green-500/20 flex items-center justify-center mx-auto mb-4 animate-bounce">
            <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h2 class="text-2xl sm:text-3xl font-bold text-green-400 mb-2">Your Portfolio is Live!</h2>
        <p class="text-gray-500 dark:text-white/50 mb-6">Share it with the world — you've earned it.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center mb-6">
            <a href="{{ $application->profile->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="btn-primary px-6 py-3 text-base flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                View Portfolio
            </a>
        </div>
        <div class="flex flex-wrap gap-2 justify-center">
            <p class="text-sm text-gray-500 dark:text-white/50 w-full mb-2">Share on:</p>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($application->profile->portfolio_url) }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 text-sm font-medium hover:bg-blue-500/20 transition">LinkedIn</a>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode('Check out my portfolio!') }}&url={{ urlencode($application->profile->portfolio_url) }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-sky-500/10 text-sky-400 text-sm font-medium hover:bg-sky-500/20 transition">Twitter</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($application->profile->portfolio_url) }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 text-sm font-medium hover:bg-blue-500/20 transition">Facebook</a>
            <button onclick="navigator.clipboard.writeText('{{ $application->profile->portfolio_url }}').then(() => { this.innerHTML = 'Copied!'; setTimeout(() => { this.innerHTML = 'Copy Link'; }, 2000); })" class="px-4 py-2 rounded-xl bg-orange-500/10 text-orange-400 text-sm font-medium hover:bg-orange-500/20 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                Copy Link
            </button>
        </div>
    </div>
    @endif

    {{-- Status Timeline --}}
    <div class="glass-card p-5 sm:p-8 animate-scale-in">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg sm:text-2xl font-bold">Application #{{ $application->id }}</h2>
                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Submitted {{ $application->submitted_at?->format('d M Y, h:i A') ?? 'Unknown' }}</p>
            </div>
            <span class="px-3 py-1.5 rounded-full text-xs font-semibold
                @if($application->status === 'published') bg-green-500/20 text-green-400 border border-green-500/30
                @elseif($application->status === 'approved') bg-blue-500/20 text-blue-400 border border-blue-500/30
                @elseif(in_array($application->status, ['submitted', 'under_review'], true)) bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                @elseif($application->status === 'revision_requested') bg-purple-500/20 text-purple-400 border border-purple-500/30
                @else bg-red-500/20 text-red-400 border border-red-500/30 @endif">
                {{ ucfirst(str_replace('_', ' ', $application->status)) }}
            </span>
        </div>

        {{-- Build Timeline --}}
        <div class="space-y-0 mb-6">
            @php
                $timeline = [];
                if ($application->submitted_at) {
                    $timeline[] = ['label' => 'Application Submitted', 'date' => $application->submitted_at, 'done' => true];
                }
                $isBuilding = $application->build_status === 'building';
                $isBuilt = $application->build_status === 'built';
                $isApproved = in_array($application->status, ['approved', 'published'], true);
                $isLive = $application->status === 'published';

                if ($isApproved && $application->reviewed_at) {
                    $timeline[] = ['label' => 'Application Approved', 'date' => $application->reviewed_at, 'done' => true];
                }
                if ($isBuilding) {
                    $timeline[] = ['label' => 'Portfolio Being Built', 'date' => $application->build_started_at, 'done' => false, 'active' => true];
                    $timeline[] = ['label' => 'Portfolio Published', 'date' => null, 'done' => false];
                } elseif ($isBuilt && $isLive) {
                    $timeline[] = ['label' => 'Portfolio Built', 'date' => $application->build_completed_at, 'done' => true];
                    $timeline[] = ['label' => 'Portfolio Published', 'date' => $application->build_completed_at, 'done' => true];
                } elseif ($isApproved && !$isBuilding && !$isBuilt) {
                    $timeline[] = ['label' => 'Portfolio Being Built', 'date' => null, 'done' => false, 'active' => true];
                    $timeline[] = ['label' => 'Portfolio Published', 'date' => null, 'done' => false];
                } elseif (in_array($application->status, ['submitted', 'under_review'])) {
                    $timeline[] = ['label' => 'Under Review', 'date' => null, 'done' => false, 'active' => true];
                    $timeline[] = ['label' => 'Approval & Build', 'date' => null, 'done' => false];
                    $timeline[] = ['label' => 'Portfolio Published', 'date' => null, 'done' => false];
                }
            @endphp
            @foreach($timeline as $item)
            <div class="flex gap-3 pb-4 {{ !$loop->last ? '' : 'pb-0' }}">
                <div class="flex flex-col items-center">
                    <div class="w-3 h-3 rounded-full flex-shrink-0 mt-1.5
                        {{ $item['done'] ? 'bg-green-500' : (isset($item['active']) ? 'bg-orange-500 ring-2 ring-orange-500/30 animate-pulse' : 'bg-gray-300 dark:bg-white/20') }}">
                    </div>
                    @if(!$loop->last)
                    <div class="w-0.5 flex-1 {{ $item['done'] ? 'bg-green-500/30' : 'bg-gray-200 dark:bg-white/10' }}"></div>
                    @endif
                </div>
                <div class="flex-1 min-w-0 pb-2">
                    <p class="text-sm font-medium text-gray-800 dark:text-white/80">{{ $item['label'] }}</p>
                    @if($item['date'])
                    <p class="text-xs text-gray-500 dark:text-white/40">{{ $item['date']->format('d M Y, h:i A') }}</p>
                    @elseif(isset($item['active']) && $item['active'])
                    <p class="text-xs text-orange-400 font-medium">In progress</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- SLA Info --}}
        @if(in_array($application->status, ['submitted', 'under_review'], true))
        <div class="glass rounded-xl p-4 bg-blue-500/5 border border-blue-500/10 mb-6">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <p class="text-sm font-medium text-blue-700 dark:text-blue-300">Estimated review time: <strong>2-3 working days</strong></p>
                    <p class="text-xs text-blue-600/80 dark:text-blue-200/60 mt-1">We'll send you an email as soon as your application has been reviewed.</p>
                </div>
            </div>
        </div>
        @endif

        {{-- Details --}}
        <div class="space-y-4">
            <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-white/5">
                <span class="text-sm text-gray-500 dark:text-white/40">Submitted On</span>
                <span class="text-sm font-medium text-gray-800 dark:text-white/80">{{ $application->submitted_at?->format('d M Y, h:i A') ?? '-' }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-white/5">
                <span class="text-sm text-gray-500 dark:text-white/40">Reviewed On</span>
                <span class="text-sm font-medium text-gray-800 dark:text-white/80">{{ $application->reviewed_at?->format('d M Y, h:i A') ?? 'Not yet reviewed' }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-white/5">
                <span class="text-sm text-gray-500 dark:text-white/40">Profile</span>
                <span class="text-sm font-medium text-gray-800 dark:text-white/80">{{ $application->profile?->full_name ?? 'N/A' }}</span>
            </div>
        </div>

        {{-- Admin Notes --}}
        @if($application->admin_notes)
        <div class="mt-6 glass rounded-xl p-4
            @if($application->status === 'revision_requested') bg-purple-500/10 border border-purple-500/20
            @elseif($application->status === 'rejected') bg-red-500/10 border border-red-500/20
            @else bg-gray-500/10 border border-gray-500/20 @endif">
            <p class="text-xs font-medium uppercase tracking-wider mb-2
                @if($application->status === 'revision_requested') text-purple-400
                @elseif($application->status === 'rejected') text-red-400
                @else text-gray-400 @endif">
                Admin Notes
            </p>
            <p class="text-sm text-gray-700 dark:text-white/70 leading-relaxed">{{ $application->admin_notes }}</p>
        </div>
        @endif

        {{-- Actions --}}
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('user.applications.index') }}" class="text-sm text-orange-400 hover:text-orange-300 hover:underline font-medium transition flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Applications
            </a>
            @if($application->status === 'revision_requested')
                <a href="{{ route('user.profile.edit') }}" class="text-sm text-purple-400 hover:text-purple-300 hover:underline font-medium transition">Edit Profile & Resubmit →</a>
            @endif
            @if($application->status === 'rejected')
                <a href="{{ route('user.profile.edit') }}" class="text-sm text-red-400 hover:text-red-300 hover:underline font-medium transition">Fix Profile & Reapply →</a>
            @endif
        </div>
    </div>
</div>
@endsection

@extends('layouts.user')

@section('page_title', 'My Profile')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    @if($profile)
    <div class="glass-card p-5 sm:p-8 animate-scale-in">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 mb-8">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold">Profile Overview</h2>
                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Your basic information and status</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('user.profile.edit') }}" class="btn-primary text-sm px-5 py-3">
                    <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Profile
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="glass rounded-2xl p-4">
                <p class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider font-medium">Full Name</p>
                <p class="text-base sm:text-lg font-semibold mt-1">{{ $profile->full_name }}</p>
            </div>
            <div class="glass rounded-2xl p-4">
                <p class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider font-medium">Profession</p>
                <p class="text-base sm:text-lg font-semibold mt-1">{{ $profile->profession ?? 'Not set' }}</p>
            </div>
            <div class="glass rounded-2xl p-4">
                <p class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider font-medium">Location</p>
                <p class="text-base sm:text-lg font-semibold mt-1">{{ $profile->location ?? 'Not set' }}</p>
            </div>
            <div class="glass rounded-2xl p-4">
                <p class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider font-medium">Phone</p>
                <p class="text-base sm:text-lg font-semibold mt-1">{{ $profile->phone ?? 'Not set' }}</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="glass rounded-2xl p-4">
                <p class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider font-medium">Portfolio Sections</p>
                <p class="text-base sm:text-lg font-semibold mt-1">{{ $profile->sections()->count() }} section(s)</p>
            </div>
            <div class="glass rounded-2xl p-4">
                <p class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider font-medium">Status</p>
                <span class="inline-block mt-1.5 px-3 py-1 rounded-full text-xs font-medium
                    @if($profile->status === 'live') bg-green-500/20 text-green-400
                    @elseif($profile->status === 'pending_review') bg-yellow-500/20 text-yellow-400
                    @elseif($profile->status === 'approved') bg-blue-500/20 text-blue-400
                    @else bg-gray-500/20 text-gray-400 @endif">
                    {{ ucfirst(str_replace('_', ' ', $profile->status)) }}
                </span>
            </div>
        </div>

        @if($profile->bio)
        <div class="glass rounded-2xl p-4 mt-4">
            <p class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider font-medium">Biography</p>
            <p class="text-gray-700 dark:text-white/70 mt-2 leading-relaxed text-sm">{{ $profile->bio }}</p>
        </div>
        @endif
    </div>
    @else
    <div class="glass-card p-12 text-center animate-scale-in">
        <div class="w-20 h-20 rounded-2xl bg-gray-800 dark:bg-white/5 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-gray-500 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">No Profile Yet</h3>
        <p class="text-gray-500 dark:text-white/40 max-w-md mx-auto mb-6">Create your profile to get started with your portfolio. Add your name, profession, and other details.</p>
        <a href="{{ route('user.profile.create') }}" class="btn-primary px-8 py-3">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Profile
        </a>
    </div>
    @endif
</div>
@endsection
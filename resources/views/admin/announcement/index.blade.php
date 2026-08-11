@extends('layouts.admin')

@section('page_title', 'Announcement Bar')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass-card p-8 animate-slide-up">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold">Announcement Bar</h2>
                <p class="text-gray-500 dark:text-white/40 text-sm mt-1">A scrolling notice bar shown at the top of the website above the navigation</p>
            </div>
        </div>

        <form action="{{ route('admin.announcement.update') }}" method="POST" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Announcement Text</label>
                <div class="relative">
                    <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-orange-500/10 via-amber-500/10 to-orange-500/10 pointer-events-none"></div>
                    <input type="text" name="text" value="{{ \App\Models\Setting::get('announcement_text', '') }}" maxlength="500"
                        class="relative w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30"
                        placeholder="e.g. New year sale — 50% off all plans!">
                </div>
                <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Leave empty to hide the bar. Max 500 characters.</p>
            </div>

            <div class="divider"></div>

            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enabled" value="0">
                    <input type="checkbox" name="enabled" value="1" {{ \App\Models\Setting::get('announcement_enabled', false) ? 'checked' : '' }}
                        class="rounded border-gray-200 dark:border-white/20 bg-gray-100 dark:bg-white/5 text-orange-500 focus:ring-orange-500 focus:ring-offset-0 focus:ring-offset-transparent w-5 h-5">
                    <span class="font-medium text-gray-700 dark:text-white/80">Enable Announcement Bar</span>
                </label>
                <p class="text-gray-400 dark:text-white/30 text-xs mt-1.5 ml-8">When enabled, the scrolling announcement bar appears at the very top of the public website.</p>
            </div>

            <div class="divider"></div>

            @if(\App\Models\Setting::get('announcement_text') && \App\Models\Setting::get('announcement_enabled', false))
            <div class="glass bg-orange-500/10 border border-orange-500/20 p-4 rounded-2xl">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div class="text-sm text-orange-200/70">
                        <p><strong>Preview:</strong> The bar is currently active and visible on the public site. Visit the <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="text-orange-400 hover:underline">homepage</a> to see it in action.</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="divider"></div>

            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500 dark:text-white/40">Changes are saved immediately</p>
                <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary px-10">
                    <span x-show="!submitting">Save Announcement</span>
                    <span x-show="submitting" class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        Saving...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

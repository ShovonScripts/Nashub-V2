@extends('layouts.admin')

@section('page_title', 'Overview Video')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass-card p-8 animate-slide-up">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold">Overview Video</h2>
                <p class="text-gray-500 dark:text-white/40 text-sm mt-1">A YouTube video shown on the homepage below the hero section</p>
            </div>
        </div>

        <form action="{{ route('admin.overview-video.update') }}" method="POST" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Eyebrow Text</label>
                <div class="relative">
                    <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-orange-500/10 via-amber-500/10 to-orange-500/10 pointer-events-none"></div>
                    <input type="text" name="eyebrow" value="{{ \App\Models\Setting::get('overview_video_eyebrow', 'See It In Action') }}" maxlength="50"
                        class="relative w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30"
                        placeholder="e.g. See It In Action">
                </div>
                <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Short uppercase label above the heading. Max 50 characters.</p>
                @error('eyebrow')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Heading Part 1</label>
                <div class="relative">
                    <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-orange-500/10 via-amber-500/10 to-orange-500/10 pointer-events-none"></div>
                    <input type="text" name="heading_part1" value="{{ \App\Models\Setting::get('overview_video_heading_part1', 'How NasHub') }}" maxlength="60"
                        class="relative w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30"
                        placeholder="e.g. How NasHub">
                </div>
                <p class="text-gray-400 dark:text-white/30 text-xs mt-1">The first part of the heading, shown in normal text color. Max 60 characters.</p>
                @error('heading_part1')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Heading Part 2 (gradient)</label>
                <div class="relative">
                    <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-orange-500/10 via-amber-500/10 to-orange-500/10 pointer-events-none"></div>
                    <input type="text" name="heading_part2" value="{{ \App\Models\Setting::get('overview_video_heading_part2', 'Works For You') }}" maxlength="60"
                        class="relative w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30"
                        placeholder="e.g. Works For You">
                </div>
                <p class="text-gray-400 dark:text-white/30 text-xs mt-1">This part appears in the accent gradient color. Max 60 characters.</p>
                @error('heading_part2')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Description</label>
                <div class="relative">
                    <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-orange-500/10 via-amber-500/10 to-orange-500/10 pointer-events-none"></div>
                    <textarea name="description" maxlength="300" rows="3"
                        class="relative w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30"
                        placeholder="e.g. Watch how easy it is to get your own professional portfolio website — no coding required">{{ \App\Models\Setting::get('overview_video_description', 'Watch how easy it is to get your own professional portfolio website — no coding required') }}</textarea>
                </div>
                <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Subtitle text below the heading. Max 300 characters.</p>
                @error('description')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="divider"></div>

            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">YouTube Video URL</label>
                <div class="relative">
                    <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-orange-500/10 via-amber-500/10 to-orange-500/10 pointer-events-none"></div>
                    <input type="text" name="video_url" value="{{ \App\Models\Setting::get('overview_video_url', '') }}" maxlength="500"
                        class="relative w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30"
                        placeholder="e.g. https://www.youtube.com/watch?v=dQw4w9WgXcQ">
                </div>
                <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Paste any YouTube URL format — watch, short, embed, or shorts links all work.</p>
                @error('video_url')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="divider"></div>

            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enabled" value="0">
                    <input type="checkbox" name="enabled" value="1" {{ \App\Models\Setting::get('overview_video_enabled', false) ? 'checked' : '' }}
                        class="rounded border-gray-200 dark:border-white/20 bg-gray-100 dark:bg-white/5 text-orange-500 focus:ring-orange-500 focus:ring-offset-0 focus:ring-offset-transparent w-5 h-5">
                    <span class="font-medium text-gray-700 dark:text-white/80">Enable Overview Video</span>
                </label>
                <p class="text-gray-400 dark:text-white/30 text-xs mt-1.5 ml-8">When enabled, the video section appears on the homepage directly below the hero.</p>
            </div>

            <div class="divider"></div>

            @php
                $videoUrl = \App\Models\Setting::get('overview_video_url', '');
                $videoEnabled = \App\Models\Setting::get('overview_video_enabled', false);
                $videoId = null;
                if ($videoUrl !== '') {
                    if (preg_match('/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $videoUrl, $m)) {
                        $videoId = $m[1];
                    }
                }
            @endphp

            @if($videoEnabled && $videoId)
            <div class="glass bg-orange-500/10 border border-orange-500/20 p-4 rounded-2xl">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div class="text-sm text-orange-200/70">
                        <p><strong>Preview:</strong> The video is active on the public site. Visit the <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="text-orange-400 hover:underline">homepage</a> to see it in action.</p>
                        <div class="mt-3 rounded-xl overflow-hidden aspect-video max-w-md">
                            <iframe src="https://www.youtube.com/embed/{{ $videoId }}" class="w-full h-full" allowfullscreen loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="divider"></div>

            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500 dark:text-white/40">Changes are saved immediately</p>
                <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary px-10">
                    <span x-show="!submitting">Save Overview Video</span>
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

@extends('layouts.admin')

@section('page_title', 'Home Hero Settings')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="glass-card p-8 animate-slide-up">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold">Home Hero Settings</h2>
                <p class="text-gray-500 dark:text-white/40 text-sm mt-1">Edit the homepage hero headline, subheadline, and theme-specific background images. Recommended size: 1920x1080px.</p>
            </div>
        </div>

        <form action="{{ route('admin.home-hero.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <div class="glass rounded-2xl p-6 border border-white/5">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-white/80 mb-4 uppercase tracking-wider">Headline & Subheadline</h3>

                <div class="grid sm:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="hero_title_line1" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Headline (Line 1)</label>
                        <input type="text" name="hero_title_line1" id="hero_title_line1" value="{{ old('hero_title_line1', $hero['hero_title_line1'] ?? '') }}" maxlength="255"
                            class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <p class="text-xs text-gray-400 dark:text-white/30 mt-1">Leave empty to use the default.</p>
                        @error('hero_title_line1')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="hero_title_highlight" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Headline Highlight</label>
                        <input type="text" name="hero_title_highlight" id="hero_title_highlight" value="{{ old('hero_title_highlight', $hero['hero_title_highlight'] ?? '') }}" maxlength="255"
                            class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <p class="text-xs text-gray-400 dark:text-white/30 mt-1">Gradient-highlighted word on the second line.</p>
                        @error('hero_title_highlight')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="hero_description" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Subheadline</label>
                    <textarea name="hero_description" id="hero_description" rows="3" maxlength="500"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('hero_description', $hero['hero_description'] ?? '') }}</textarea>
                    <p class="text-xs text-gray-400 dark:text-white/30 mt-1">Leave empty to use the default.</p>
                    @error('hero_description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="glass rounded-2xl p-6 border border-white/5">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-white/80 mb-4 uppercase tracking-wider">Background Images</h3>
                <p class="text-xs text-gray-400 dark:text-white/30 mb-6">Upload one image per theme. The hero background switches automatically when visitors toggle light/dark mode. JPG, PNG, WebP. Max 5MB each.</p>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label for="background_light" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Light Mode Background</label>
                        <input type="file" name="background_light" id="background_light" accept="image/jpg,image/jpeg,image/png,image/webp"
                            class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-orange-500 file:text-white file:text-sm file:font-medium hover:file:bg-orange-600">
                        @if($lightImage)
                        <div class="mt-3 flex items-center gap-4">
                            <img src="{{ asset($lightImage) }}" alt="Light background" loading="lazy" class="w-32 h-20 rounded-lg object-cover border border-white/5">
                            <label class="inline-flex items-center gap-2 text-xs text-red-400 cursor-pointer">
                                <input type="checkbox" name="remove_background_light" value="1" class="rounded border-gray-300 dark:border-white/10 text-red-500 focus:ring-red-500">
                                Remove
                            </label>
                        </div>
                        @endif
                        @error('background_light')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="background_dark" class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Dark Mode Background</label>
                        <input type="file" name="background_dark" id="background_dark" accept="image/jpg,image/jpeg,image/png,image/webp"
                            class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-orange-500 file:text-white file:text-sm file:font-medium hover:file:bg-orange-600">
                        @if($darkImage)
                        <div class="mt-3 flex items-center gap-4">
                            <img src="{{ asset($darkImage) }}" alt="Dark background" loading="lazy" class="w-32 h-20 rounded-lg object-cover border border-white/5">
                            <label class="inline-flex items-center gap-2 text-xs text-red-400 cursor-pointer">
                                <input type="checkbox" name="remove_background_dark" value="1" class="rounded border-gray-300 dark:border-white/10 text-red-500 focus:ring-red-500">
                                Remove
                            </label>
                        </div>
                        @endif
                        @error('background_dark')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="btn-primary px-6 py-2">Save Home Hero</button>
                <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700 dark:text-white/50 dark:hover:text-white text-sm">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

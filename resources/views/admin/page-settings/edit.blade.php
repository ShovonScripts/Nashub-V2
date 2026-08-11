@extends('layouts.admin')

@section('page_title', 'Edit Hero: ' . str_replace('-', ' ', ucfirst($setting->page)))

@section('content')
<div class="glass-card animate-scale-in max-w-2xl">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <h2 class="text-xl font-semibold capitalize">{{ str_replace('-', ' ', $setting->page) }} Page Hero</h2>
        <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Customize the hero section for this page.</p>
    </div>
    <form action="{{ route('admin.page-settings.update', $setting->page) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm font-medium mb-2">Hero Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $setting->title) }}" maxlength="255"
                class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">
            <p class="text-xs text-gray-500 mt-1">Leave empty to use the default page title.</p>
            @error('title')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="subtitle" class="block text-sm font-medium mb-2">Hero Subtitle</label>
            <textarea name="subtitle" id="subtitle" rows="3" maxlength="500"
                class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('subtitle', $setting->subtitle) }}</textarea>
            <p class="text-xs text-gray-500 mt-1">Leave empty to use the default page subtitle.</p>
            @error('subtitle')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="background_image" class="block text-sm font-medium mb-2">Background Image</label>
            <div class="flex items-start gap-4">
                <div class="flex-1">
                    <input type="file" name="background_image" id="background_image" accept="image/jpg,image/jpeg,image/png,image/webp"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-orange-500 file:text-white file:text-sm file:font-medium hover:file:bg-orange-600">
                    <p class="text-xs text-gray-500 mt-1">Optional. JPG, PNG, WebP. Max 2MB.</p>
                    @error('background_image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @if($setting->background_image)
                <div class="flex-shrink-0">
                    <img src="{{ asset('storage/' . $setting->background_image) }}" alt="" loading="lazy" class="w-24 h-16 rounded-lg object-cover border border-white/5">
                </div>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary px-6 py-2">Update Hero</button>
            <a href="{{ route('admin.page-settings.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-white/50 dark:hover:text-white text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection

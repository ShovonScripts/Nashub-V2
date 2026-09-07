@extends('layouts.user')

@section('page_title', 'Media Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-6 sm:p-8 animate-scale-in">
        <h2 class="text-xl sm:text-2xl font-bold mb-6">File Details</h2>

        @if(in_array($media->file_type, ['avatar', 'project_image', 'gallery']))
        <div class="mb-6">
            <img src="{{ $media->getUrl() }}" alt="{{ $media->original_name }}" loading="lazy" class="w-full h-48 sm:h-64 object-cover rounded-2xl">
        </div>
        @endif

        <div class="space-y-4">
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50 text-sm">File Name</span>
                <span class="text-sm text-right max-w-[60%] truncate">{{ $media->original_name }}</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50 text-sm">Type</span>
                <span class="capitalize text-sm">{{ str_replace('_', ' ', $media->file_type) }}</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50 text-sm">Size</span>
                <span class="text-sm">{{ number_format($media->size / 1024, 1) }} KB</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50 text-sm">Uploaded</span>
                <span class="text-sm">{{ $media->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('user.media.index') }}" class="text-indigo-400 hover:underline flex items-center text-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Back to Media
            </a>
            <form action="{{ route('user.media.destroy', $media->id) }}" method="POST" onsubmit="return confirm('Delete this file?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection

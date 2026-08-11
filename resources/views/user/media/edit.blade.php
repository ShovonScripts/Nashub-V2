@extends('layouts.user')

@section('page_title', 'Edit Media')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-5 sm:p-8 animate-scale-in">
        <h2 class="text-lg sm:text-2xl font-bold mb-6">Replace File</h2>

        @if(in_array($media->file_type, ['avatar', 'project_image', 'gallery']))
        <div class="mb-6">
            <img src="{{ $media->getUrl() }}" alt="{{ $media->original_name }}" loading="lazy" class="w-full h-48 object-cover rounded-2xl">
        </div>
        @endif

        <form action="{{ route('user.media.update', $media->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">New File</label>
                <input type="file" name="file" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                <p class="text-gray-500 dark:text-white/40 text-xs mt-2">Leave empty to keep current file</p>
            </div>
            <button type="submit" class="btn-primary w-full">Update File</button>
        </form>
    </div>
</div>
@endsection

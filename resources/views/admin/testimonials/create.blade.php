@extends('layouts.admin')

@section('page_title', 'Add Testimonial')

@section('content')
<div class="glass-card animate-scale-in max-w-2xl">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <h2 class="text-xl font-semibold">Add New Testimonial</h2>
    </div>
    <form action="{{ route('admin.testimonials.store') }}" method="POST" class="p-6 space-y-6">
        @csrf
        <div>
            <label for="author_name" class="block text-sm font-medium mb-2">Author Name</label>
            <input type="text" name="author_name" id="author_name" value="{{ old('author_name') }}" required
                class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('author_name') border-red-500 @enderror">
            @error('author_name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="content" class="block text-sm font-medium mb-2">Testimonial Content</label>
            <textarea name="content" id="content" rows="5" required
                class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-white/5 focus:outline-none focus:ring-2 focus:ring-orange-500 @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>
            @error('content')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary px-6 py-2">Save Testimonial</button>
            <a href="{{ route('admin.testimonials.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-white/50 dark:hover:text-white text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection

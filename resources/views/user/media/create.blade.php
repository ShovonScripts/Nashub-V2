@extends('layouts.user')

@section('page_title', 'Upload Media')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-6 sm:p-8 animate-scale-in">
        <h2 class="text-xl sm:text-2xl font-bold mb-6">Upload File</h2>
        <form action="{{ route('user.media.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-white/70 mb-2">File</label>
                <input type="file" name="file" required class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-white/70 mb-2">File Type</label>
                <select name="file_type" required class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white">
                    <option value="avatar">Avatar (max 2MB, jpg/png/webp)</option>
                    <option value="cv">CV/Resume (max 5MB, pdf/doc/docx)</option>
                    <option value="project_image">Project Image (max 3MB, jpg/png/webp)</option>
                    <option value="gallery">Gallery Image (max 3MB, jpg/png/webp)</option>
                </select>
            </div>
            <button type="submit" class="btn-primary w-full">Upload</button>
        </form>
    </div>
</div>
@endsection

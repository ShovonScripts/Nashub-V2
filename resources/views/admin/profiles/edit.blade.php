@extends('layouts.admin')

@section('page_title', 'Edit Profile: ' . $profile->full_name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-8 animate-scale-in">
        <h2 class="text-2xl font-bold mb-6">Edit Profile</h2>
        <form action="{{ route('admin.profiles.update', $profile->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Full Name</label>
                <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Profession</label>
                <input type="text" name="profession" value="{{ old('profession', $profile->profession) }}" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Bio</label>
                <textarea name="bio" rows="4" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">{{ old('bio', $profile->bio) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Location</label>
                    <input type="text" name="location" value="{{ old('location', $profile->location) }}" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Live Link (Portfolio URL)</label>
                <input type="text" name="portfolio_url" value="{{ old('portfolio_url', $profile->portfolio_url) }}" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="www.example.com or https://example.com">
                <p class="text-xs text-gray-500 dark:text-white/30 mt-1.5">The full URL where this portfolio is hosted. Used for the "View Portfolio" button on the frontend.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Showcase Image (screenshot of the portfolio)</label>
                @if($profile->showcase_image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $profile->showcase_image) }}" alt="" loading="lazy" class="h-32 rounded-lg object-cover border border-white/5">
                </div>
                @endif
                <input type="file" name="showcase_image" accept="image/*" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-orange-500/10 file:text-orange-400 hover:file:bg-orange-500/20">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                    @foreach(['draft', 'pending_review', 'approved', 'live', 'suspended'] as $status)
                    <option value="{{ $status }}" {{ $profile->status === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" {{ $profile->is_featured ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-gray-300 dark:border-white/10 text-orange-500 focus:ring-orange-500">
                <span class="text-sm text-gray-700 dark:text-white/70">Feature on homepage showcase</span>
            </label>

            <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary w-full">
                <span x-show="!submitting">Save Changes</span>
                <span x-show="submitting" class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    Saving...
                </span>
            </button>
        </form>
    </div>
</div>
@endsection

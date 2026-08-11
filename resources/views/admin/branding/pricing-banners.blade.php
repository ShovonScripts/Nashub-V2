@extends('layouts.admin')

@section('page_title', 'Pricing Banners')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="glass-card p-8 animate-slide-up">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold">Pricing Banners</h2>
                <p class="text-gray-500 dark:text-white/40 text-sm mt-1">Manage carousel banner images shown on the home page pricing section. Recommended size: 1200x600px.</p>
            </div>
        </div>

        <form action="{{ route('admin.settings.pricing-banners.upload') }}" method="POST" enctype="multipart/form-data" class="glass rounded-2xl p-6 border border-white/5 mb-8">
            @csrf
            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-3">Add New Banner Images</label>
            <div class="flex items-center gap-4">
                <div class="flex-1">
                    <input type="file" name="pricing_banners[]" multiple accept="image/png,image/jpeg,image/jpg,image/webp"
                        class="w-full px-4 py-3 glass-input text-gray-600 dark:text-white/60 file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-orange-500/10 file:text-orange-400 file:font-medium file:cursor-pointer">
                    <p class="text-gray-400 dark:text-white/30 text-xs mt-2">PNG, JPG, WebP. Max 5MB each.</p>
                </div>
                <button type="submit" class="btn-primary whitespace-nowrap px-6">Upload</button>
            </div>
        </form>

        @php
            $pricingBanners = json_decode(\App\Models\Content::get('home', 'pricing_banners', '[]'), true);
        @endphp

        @if(count($pricingBanners) > 0)
        <div>
            <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-3">Current Banners ({{ count($pricingBanners) }})</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($pricingBanners as $index => $banner)
                <div class="relative group rounded-xl overflow-hidden border border-white/5 bg-white/5">
                    <img src="{{ asset($banner['path']) }}" alt="{{ $banner['alt'] ?? 'Pricing banner' }}" loading="lazy" class="w-full aspect-video object-cover">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        <form action="{{ route('admin.settings.pricing-banners.delete') }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                            @csrf
                            <input type="hidden" name="index" value="{{ $index }}">
                            <button type="submit" class="px-3 py-1.5 bg-red-500/80 text-white text-xs rounded-lg hover:bg-red-600 transition-colors">Delete</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="glass rounded-2xl p-10 text-center border border-white/5">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-orange-500/10 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <p class="text-gray-400 dark:text-white/40 text-sm">No pricing banners yet. Upload some above to get started.</p>
        </div>
        @endif
    </div>
</div>
@endsection
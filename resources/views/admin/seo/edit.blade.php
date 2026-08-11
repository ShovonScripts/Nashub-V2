@extends('layouts.admin')

@section('page_title', 'SEO - ' . $label)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="glass-card p-8 animate-slide-up">
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('admin.seo.index') }}" class="p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-white/5 transition text-gray-500 dark:text-white/40 hover:text-gray-800 dark:hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <h2 class="text-2xl font-bold">{{ $label }}</h2>
                <p class="text-gray-500 dark:text-white/40 text-sm mt-0.5">Configure SEO settings for this page</p>
            </div>
        </div>

        <form action="{{ route('admin.seo.update', $page) }}" method="POST" class="space-y-8">
            @csrf

            <div>
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    Basic Meta Tags
                </h3>
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">
                            Page Title
                            <span class="text-gray-400 dark:text-white/30 font-normal ml-1">(max 70 chars)</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title', $seo->title) }}" maxlength="70" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Professional Portfolio Websites | NasHub">
                        <p class="text-gray-400 dark:text-white/30 text-xs mt-1"><span id="titleCount">{{ strlen(old('title', $seo->title) ?? '') }}</span>/70 characters</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">
                            Meta Description
                            <span class="text-gray-400 dark:text-white/30 font-normal ml-1">(max 160 chars)</span>
                        </label>
                        <textarea name="description" rows="3" maxlength="160" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Get a professional portfolio website built for you. No coding needed.">{{ old('description', $seo->description) }}</textarea>
                        <p class="text-gray-400 dark:text-white/30 text-xs mt-1"><span id="descCount">{{ strlen(old('description', $seo->description) ?? '') }}</span>/160 characters</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Keywords</label>
                        <input type="text" name="keywords" value="{{ old('keywords', $seo->keywords) }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="portfolio, website, professional, design">
                        <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Comma-separated keywords</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Canonical URL</label>
                        <input type="url" name="canonical_url" value="{{ old('canonical_url', $seo->canonical_url) }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="https://nashub.uk">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Robots Directive</label>
                        <select name="robots" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white">
                            <option value="index,follow" {{ old('robots', $seo->robots ?? 'index,follow') === 'index,follow' ? 'selected' : '' }}>index, follow (Default)</option>
                            <option value="noindex,follow" {{ old('robots', $seo->robots) === 'noindex,follow' ? 'selected' : '' }}>noindex, follow</option>
                            <option value="index,nofollow" {{ old('robots', $seo->robots) === 'index,nofollow' ? 'selected' : '' }}>index, nofollow</option>
                            <option value="noindex,nofollow" {{ old('robots', $seo->robots) === 'noindex,nofollow' ? 'selected' : '' }}>noindex, nofollow</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            <div>
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Open Graph (Social Sharing)
                </h3>
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">OG Title</label>
                        <input type="text" name="og_title" value="{{ old('og_title', $seo->og_title) }}" maxlength="70" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Same as page title if empty">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">OG Description</label>
                        <textarea name="og_description" rows="2" maxlength="200" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="Same as meta description if empty">{{ old('og_description', $seo->og_description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">OG Image URL</label>
                        <input type="text" name="og_image" value="{{ old('og_image', $seo->og_image) }}" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30" placeholder="https://nashub.uk/og-image.jpg">
                        <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Recommended: 1200x630px PNG or JPG</p>
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            <div>
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    Schema Markup (JSON-LD)
                </h3>
                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-white/60 mb-2">Structured Data</label>
                    <textarea name="schema_markup" rows="6" class="w-full px-4 py-3 glass-input text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-white/30 font-mono text-sm" placeholder='{"@@context": "https://schema.org", "@@type": "WebSite"}'>{{ old('schema_markup', $seo->schema_markup ? json_encode($seo->schema_markup, JSON_PRETTY_PRINT) : '') }}</textarea>
                    <p class="text-gray-400 dark:text-white/30 text-xs mt-1">Valid JSON-LD structured data</p>
                </div>
            </div>

            <div class="divider"></div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="active" value="0">
                    <input type="checkbox" name="active" value="1" {{ old('active', $seo->active ?? true) ? 'checked' : '' }} class="rounded border-gray-200 dark:border-white/20 bg-gray-100 dark:bg-white/5 text-orange-500 focus:ring-orange-500 focus:ring-offset-0 focus:ring-offset-transparent w-4 h-4">
                    <span class="text-sm text-gray-600 dark:text-white/60">Active</span>
                </label>
                <button type="submit" class="btn-primary px-8">Save SEO Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.querySelector('input[name="title"]');
    const titleCount = document.getElementById('titleCount');
    const descInput = document.querySelector('textarea[name="description"]');
    const descCount = document.getElementById('descCount');

    if (titleInput && titleCount) {
        titleInput.addEventListener('input', function() {
            titleCount.textContent = this.value.length;
        });
    }

    if (descInput && descCount) {
        descInput.addEventListener('input', function() {
            descCount.textContent = this.value.length;
        });
    }
});
</script>
@endpush

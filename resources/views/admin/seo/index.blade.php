@extends('layouts.admin')

@section('page_title', 'SEO Manager')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="glass-card p-8 animate-slide-up">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold">SEO Manager</h2>
                <p class="text-gray-500 dark:text-white/40 text-sm mt-1">Manage meta tags, Open Graph, and structured data for each page</p>
            </div>
        </div>

        <div class="space-y-4">
            @foreach($seoPages as $key => $pageInfo)
            @php
                $seo = $pageInfo['data'];
                $hasData = $seo && ($seo->title || $seo->description);
            @endphp
            <a href="{{ route('admin.seo.edit', $key) }}" class="glass rounded-2xl p-6 flex items-center justify-between group hover:bg-gray-100 dark:hover:bg-white/5 transition-all duration-300 block">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl {{ $hasData ? 'bg-red-500/15 border border-red-500/20' : 'bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10' }} flex items-center justify-center">
                        <svg class="w-6 h-6 {{ $hasData ? 'text-red-400' : 'text-gray-400 dark:text-white/30' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold group-hover:text-red-400 transition-colors">{{ $pageInfo['label'] }}</h3>
                        <p class="text-gray-500 dark:text-white/40 text-sm mt-0.5">
                            @if($hasData)
                                <span class="text-green-400">Configured</span>
                                @if($seo->title)
                                    &middot; {{ Str::limit($seo->title, 50) }}
                                @endif
                            @else
                                Not configured yet
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if($seo && !$seo->active)
                    <span class="badge badge-yellow">Disabled</span>
                    @endif
                    <svg class="w-5 h-5 text-gray-300 dark:text-white/20 group-hover:text-red-400 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </a>
            @endforeach
        </div>

        <div class="divider my-8"></div>

        <div class="glass rounded-2xl p-6">
            <h3 class="font-semibold mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                SEO Quick Tips
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="flex items-start gap-3">
                    <span class="text-red-400 font-bold mt-0.5">01</span>
                    <p class="text-gray-500 dark:text-white/50">Keep titles under 60 characters for optimal display in search results</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-red-400 font-bold mt-0.5">02</span>
                    <p class="text-gray-500 dark:text-white/50">Write unique descriptions between 120-160 characters for each page</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-red-400 font-bold mt-0.5">03</span>
                    <p class="text-gray-500 dark:text-white/50">Use relevant keywords naturally, avoid keyword stuffing</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-red-400 font-bold mt-0.5">04</span>
                    <p class="text-gray-500 dark:text-white/50">Set OG images to 1200x630px for best social media sharing</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.frontend')

@section('title', 'Search: ' . e($q) . ' - ' . config('app.name'))
@section('meta_description', 'Search results for ' . e($q))

@php
    $highlight = fn($text) => preg_replace('/(' . preg_quote($q, '/') . ')/iu', '<mark class="bg-orange-500/20 text-orange-400 rounded-sm px-0.5">$1</mark>', e($text));
@endphp

@section('content')
<section class="pt-12 pb-32 relative overflow-hidden min-h-[60vh]">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px]"></div>
    </div>

    <div class="relative z-10 max-w-5xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-3xl sm:text-4xl font-bold mb-4">Search</h1>
            <form action="{{ route('search') }}" method="GET" class="max-w-xl mx-auto">
                <div class="flex items-center glass-input rounded-xl overflow-hidden border border-white/10 focus-within:border-orange-500/30 transition">
                    <svg class="w-5 h-5 text-gray-400 ml-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="q" value="{{ e($q) }}" placeholder="Search blog posts and portfolios..." class="flex-1 px-3 py-3.5 bg-transparent text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30 focus:outline-none text-sm" minlength="2" autofocus>
                    <button type="submit" class="px-5 py-3.5 text-orange-400 hover:text-orange-300 transition font-medium text-sm">Search</button>
                </div>
            </form>
        </div>

        @php $total = $blogs->count() + $portfolios->count(); @endphp

        @if($total > 0)
        <div x-data="{ tab: 'all' }">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <p class="text-sm text-gray-500 dark:text-white/40">{{ $total }} result{{ $total !== 1 ? 's' : '' }} for "{{ e($q) }}"</p>
                <div class="flex items-center gap-1.5 bg-white/5 rounded-xl p-1 border border-white/5">
                    <button @click="tab = 'all'" class="px-3 py-1.5 text-xs font-medium rounded-lg transition-all duration-200" :class="tab === 'all' ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-400 hover:text-white'">All</button>
                    <button @click="tab = 'portfolios'" class="px-3 py-1.5 text-xs font-medium rounded-lg transition-all duration-200" :class="tab === 'portfolios' ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-400 hover:text-white'">Portfolios</button>
                    <button @click="tab = 'blogs'" class="px-3 py-1.5 text-xs font-medium rounded-lg transition-all duration-200" :class="tab === 'blogs' ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-400 hover:text-white'">Blog Posts</button>
                </div>
            </div>

            <div class="space-y-10">
                @if($portfolios->count() > 0)
                <div x-show="tab === 'all' || tab === 'portfolios'" x-transition:enter="transition ease-out duration-200">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <h2 class="text-lg font-semibold">Portfolios <span class="text-orange-400 text-sm font-normal">({{ $portfolios->count() }})</span></h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($portfolios as $profile)
                        <a href="{{ route('portfolio.show', $profile->slug) }}" class="group flex gap-4 glass rounded-2xl p-4 hover:bg-white/5 transition">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-orange-500/20 to-amber-500/20 flex items-center justify-center flex-shrink-0 text-lg font-bold text-orange-400 border border-white/5">
                                {{ substr($profile->full_name, 0, 1) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="font-semibold group-hover:text-orange-400 transition text-sm">{!! $highlight($profile->full_name) !!}</h3>
                                @if($profile->profession)
                                <p class="text-xs text-orange-400/80 mt-0.5">{!! $highlight($profile->profession) !!}</p>
                                @endif
                                <div class="flex items-center gap-3 mt-1.5 text-[11px] text-gray-400 dark:text-white/30">
                                    @if($profile->location)
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {!! $highlight($profile->location) !!}
                                    </span>
                                    @endif
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-orange-500/10 text-orange-400 rounded-md">Portfolio</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($blogs->count() > 0)
                <div x-show="tab === 'all' || tab === 'blogs'" x-transition:enter="transition ease-out duration-200">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        <h2 class="text-lg font-semibold">Blog Posts <span class="text-orange-400 text-sm font-normal">({{ $blogs->count() }})</span></h2>
                    </div>
                    <div class="space-y-4">
                        @foreach($blogs as $post)
                        <a href="{{ route('blog.show', $post->slug) }}" class="flex gap-4 glass rounded-2xl p-4 hover:bg-white/5 transition group">
                            <div class="w-20 h-14 rounded-xl overflow-hidden flex-shrink-0 bg-gradient-to-br from-orange-500/20 to-amber-500/20 border border-white/5">
                                @if($post->featured_image)
                                <img src="{{ $post->featured_image_url }}" alt="" loading="lazy" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-orange-400/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-sm font-semibold group-hover:text-orange-400 transition line-clamp-1">{!! $highlight($post->title) !!}</h3>
                                @if($post->excerpt)
                                <p class="text-xs text-gray-500 dark:text-white/50 mt-0.5 line-clamp-1">{!! $highlight(Str::limit($post->excerpt, 100)) !!}</p>
                                @endif
                                <div class="flex items-center gap-3 mt-1.5 text-[11px] text-gray-400 dark:text-white/30">
                                    <span>{{ $post->published_at->format('d M Y') }}</span>
                                    <span>&middot;</span>
                                    <span>{{ $post->author->name }}</span>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-orange-500/10 text-orange-400 rounded-md">Article</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @else
        <div class="text-center py-16">
            <div class="w-16 h-16 rounded-2xl bg-gray-500/10 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <p class="text-gray-500 dark:text-white/50 mb-2">No results found for "{{ e($q) }}"</p>
            <p class="text-sm text-gray-400 dark:text-white/30">Try different keywords or browse our <a href="{{ route('blog.index') }}" class="text-orange-400 hover:underline">blog</a> or <a href="{{ route('showcase') }}" class="text-orange-400 hover:underline">showcase</a>.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-2">
                <span class="text-xs text-gray-400 dark:text-white/30">Suggestions:</span>
                <a href="{{ route('search', ['q' => 'portfolio']) }}" class="text-xs px-3 py-1 rounded-full bg-white/5 border border-white/10 text-gray-400 hover:text-orange-400 hover:border-orange-400/30 transition">portfolio</a>
                <a href="{{ route('search', ['q' => 'design']) }}" class="text-xs px-3 py-1 rounded-full bg-white/5 border border-white/10 text-gray-400 hover:text-orange-400 hover:border-orange-400/30 transition">design</a>
                <a href="{{ route('search', ['q' => 'developer']) }}" class="text-xs px-3 py-1 rounded-full bg-white/5 border border-white/10 text-gray-400 hover:text-orange-400 hover:border-orange-400/30 transition">developer</a>
                <a href="{{ route('search', ['q' => 'photography']) }}" class="text-xs px-3 py-1 rounded-full bg-white/5 border border-white/10 text-gray-400 hover:text-orange-400 hover:border-orange-400/30 transition">photography</a>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
@extends('layouts.frontend')

@section('title', 'Blog - ' . config('app.name'))
@section('meta_description', 'Read our latest blog posts and articles about portfolio building, career tips, personal branding, and professional growth.')
@push('meta')
@if($posts->previousPageUrl())<link rel="prev" href="{{ $posts->previousPageUrl() }}">@endif
@if($posts->nextPageUrl())<link rel="next" href="{{ $posts->nextPageUrl() }}">@endif
@endpush

@section('content')
<section class="pt-20 pb-24 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        @if($hero?->background_image)
        <img src="{{ asset('storage/' . $hero->background_image) }}" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/60"></div>
        @else
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
        @endif
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center animate-slide-up">
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Our Blog</p>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-6 tracking-tight">@if($hero?->title){{ $hero->title }}@else Insights & <span class="text-gradient">Guides</span>@endif</h1>
            <p class="text-xl text-gray-500 dark:text-white/40 max-w-2xl mx-auto">{{ $hero?->subtitle ?? 'Tips, tutorials, and strategies to help you build a standout professional presence.' }}</p>
            <a href="{{ route('blog.feed') }}" class="inline-flex items-center gap-1.5 text-sm text-orange-400 hover:text-orange-300 mt-4 transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 20.001C19 11.729 12.271 5 4 5v2c7.168 0 13 5.832 13 13.001h2z"/><path d="M12 20.001h2C14 14.486 9.514 10 4 10v2c4.411 0 8 3.589 8 8.001z"/><circle cx="6" cy="18" r="2"/></svg>
                RSS Feed
            </a>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-6 lg:px-8 pt-16">
    @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $i => $post)
            <article class="glass-strong rounded-3xl overflow-hidden group border border-white/5 hover:border-orange-500/20 transition-all duration-300 animate-scale-in stagger-{{ ($i % 3) + 1 }}" style="opacity: 0;">
                @if($post->featured_image)
                <div class="aspect-[16/10] overflow-hidden">
                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                @else
                <div class="aspect-[16/10] bg-gradient-to-br from-orange-500/10 to-amber-500/10 flex items-center justify-center">
                    <svg class="w-14 h-14 text-orange-400/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                </div>
                @endif

                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-400 dark:text-white/40 mb-3">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $post->published_at->format('d M Y') }}
                        </span>
                        <span>&middot;</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            {{ $post->comments->count() }}
                        </span>
                        <span>&middot;</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            {{ $post->likes->count() }}
                        </span>
                    </div>

                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-orange-400 transition-colors duration-300">
                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                    </h2>

                    @if($post->excerpt)
                    <p class="text-sm text-gray-500 dark:text-white/40 leading-relaxed line-clamp-2 mb-4">{{ $post->excerpt }}</p>
                    @endif

                    <div class="flex items-center justify-between pt-4 border-t border-white/5">
                        <span class="text-xs text-gray-400 dark:text-white/40">By {{ $post->author->name }}</span>
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-sm text-orange-400 group-hover:translate-x-1 transition-transform duration-300 inline-flex items-center gap-1">
                            Read More
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        @if($posts->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $posts->links() }}
        </div>
        @endif

        <div class="mt-24 animate-slide-up" style="opacity: 0;">
                <div class="glass-strong rounded-3xl p-8 sm:p-12 max-w-3xl mx-auto text-center border border-white/5">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">Ready to build your own portfolio?</h2>
                <p class="text-lg text-gray-500 dark:text-white/40 mb-8 max-w-lg mx-auto">Join hundreds of professionals who trust NasHub with their online presence. Plans start from just £10 with 3 months free hosting.</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('register') }}" class="btn-primary px-8 py-3">Create Your Portfolio</a>
                    <a href="{{ route('showcase') }}" class="btn-secondary px-8 py-3">View Examples</a>
                </div>
            </div>
        </div>

        @else
        <div class="text-center py-20">
            <div class="glass-strong rounded-3xl inline-block p-8 sm:p-12 border border-white/5 animate-scale-in">
                <div class="icon-box icon-box-orange mx-auto mb-6">
                    <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                </div>
                <p class="text-gray-500 dark:text-white/50 text-lg mb-2">No blog posts published yet.</p>
                <p class="text-gray-400 dark:text-white/30 text-sm mb-6">Check back soon for new content!</p>
                <a href="{{ route('home') }}" class="btn-secondary">Back to Home</a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

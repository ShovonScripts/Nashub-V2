@extends('layouts.frontend')

@section('title', 'Portfolio Showcase - ' . config('app.name'))
@section('meta_description', 'See real examples of portfolios created by NasHub. Professional portfolio websites built for real people.')
@push('meta')
@if($profiles->previousPageUrl())<link rel="prev" href="{{ $profiles->previousPageUrl() }}">@endif
@if($profiles->nextPageUrl())<link rel="next" href="{{ $profiles->nextPageUrl() }}">@endif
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
            <p class="text-orange-400 text-sm font-medium uppercase tracking-widest mb-3">Showcase</p>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-6 tracking-tight">@if($hero?->title){{ $hero->title }}@else Portfolio <span class="text-gradient">Showcase</span>@endif</h1>
            <p class="text-xl text-gray-500 dark:text-white/40 max-w-2xl mx-auto">{{ $hero?->subtitle ?? 'Real portfolios. Real results. See what we create for our clients.' }}</p>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-6 lg:px-8 pt-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($profiles as $i => $profile)
            <a href="{{ $profile->portfolio_url ?: route('portfolio.show', $profile->slug) }}" {{ $profile->portfolio_url ? 'target=_blank rel=noopener noreferrer' : '' }} class="glass-strong rounded-3xl block overflow-hidden group border border-white/5 hover:border-orange-500/20 transition-all duration-300" data-reveal="scale" data-reveal-delay="{{ ($i % 3) * 100 }}">
                @if($profile->showcase_image)
                <img src="{{ asset('storage/' . $profile->showcase_image) }}" alt="{{ $profile->full_name }}" loading="lazy" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-48 bg-gradient-to-br from-orange-500/20 to-amber-500/20 flex items-center justify-center">
                    @php
                        $avatar = $profile->media->where('file_type', 'avatar')->first();
                    @endphp
                    @if($avatar)
                    <img src="{{ $avatar->getUrl() }}" alt="{{ $profile->full_name }}" loading="lazy" class="w-16 h-16 rounded-xl object-cover border-2 border-white/10 shadow-lg">
                    @else
                    <div class="w-16 h-16 rounded-xl bg-orange-500 flex items-center justify-center text-2xl font-bold text-white shadow-lg">
                        {{ substr($profile->full_name, 0, 1) }}
                    </div>
                    @endif
                </div>
                @endif
                <div class="p-6">
                    <h3 class="text-lg font-semibold group-hover:text-orange-400 transition-colors duration-300">{{ $profile->full_name }}</h3>
                    <p class="text-orange-400/70 text-sm">{{ $profile->profession }}</p>
                    <p class="text-gray-500 dark:text-white/40 text-sm mt-3 leading-relaxed line-clamp-2">{{ Str::limit($profile->bio, 120) }}</p>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-orange-400 text-sm group-hover:translate-x-1 transition-transform duration-300 inline-flex items-center">
                            View Portfolio
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </span>
                        <span class="text-xs text-gray-400 dark:text-white/30 bg-white/5 dark:bg-white/5 px-2 py-1 rounded-full">Built in 2-3 days</span>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-20">
                <div class="glass-strong rounded-3xl inline-block p-8 sm:p-12 border border-white/5 animate-scale-in">
                    <div class="icon-box icon-box-orange mx-auto mb-6">
                        <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <p class="text-gray-500 dark:text-white/50 text-lg mb-6">No portfolios to showcase yet. Be the first!</p>
                    <a href="{{ route('register') }}" class="btn-primary">Get Started</a>
                </div>
            </div>
            @endforelse
        </div>

        @if($profiles->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $profiles->links() }}
        </div>
        @endif

        {{-- CTA Banner --}}
        @if($profiles->count() > 0)
        <div class="mt-24" data-reveal="fade">
            <div class="glass-strong rounded-3xl p-8 sm:p-12 max-w-3xl mx-auto text-center border border-white/5">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">Ready for your own portfolio?</h2>
                <p class="text-lg text-gray-500 dark:text-white/40 mb-8 max-w-lg mx-auto">Join our growing community of professionals. Your portfolio could be featured here. Plans start from just £10 with 3 months free hosting.</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('register') }}" class="btn-primary px-8 py-3">Create Your Portfolio</a>
                    <a href="{{ route('pricing') }}" class="btn-secondary px-8 py-3">View Pricing</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.frontend')

@section('title', $profile->full_name . ' - Portfolio')

@section('content')
<section class="pt-4 pb-24 relative">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-[140px] animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-orange-600/4 rounded-full blur-[120px] animate-float-delay"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 lg:px-8">
        <div class="glass-strong rounded-3xl p-8 md:p-12 animate-scale-in">
            <div class="text-center mb-12">
                @php
                    $avatar = $profile->media->where('file_type', 'avatar')->first();
                @endphp
                @if($avatar)
                <img src="{{ $avatar->getUrl() }}" alt="{{ $profile->full_name }}" loading="lazy" class="w-28 h-28 rounded-2xl mx-auto mb-6 object-cover border-4 border-orange-500/20">
                @else
                <div class="w-28 h-28 rounded-2xl mx-auto mb-6 bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center text-4xl font-bold">
                    {{ substr($profile->full_name, 0, 1) }}
                </div>
                @endif
                <h1 class="text-4xl md:text-5xl font-bold tracking-tight">{{ $profile->full_name }}</h1>
                @if($profile->profession)
                <p class="text-xl text-orange-400 mt-3">{{ $profile->profession }}</p>
                @endif
                @if($profile->location)
                <p class="text-gray-500 dark:text-white/40 mt-2 flex items-center justify-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    {{ $profile->location }}
                </p>
                @endif
            </div>

            @if($profile->bio)
            <div class="mb-12">
                <p class="text-gray-500 dark:text-white/50 text-lg leading-relaxed">{{ $profile->bio }}</p>
            </div>
            @endif

            @foreach($profile->sections as $section)
            <div class="mb-12 pb-8 border-b border-gray-200 dark:border-white/5 last:border-0 last:pb-0 last:mb-0">
                <h2 class="text-2xl font-bold mb-6 capitalize flex items-center">
                    <span class="w-1 h-6 bg-gradient-to-b from-orange-500 to-orange-600 rounded-full mr-3"></span>
                    {{ str_replace('_', ' ', $section->section_type) }}
                </h2>

                @if($section->section_type === 'experience' || $section->section_type === 'education')
                <div class="space-y-6">
                    @foreach($section->content as $item)
                    <div class="glass rounded-2xl p-6 hover:bg-gray-100 dark:hover:bg-white/5 transition duration-300">
                        <h3 class="text-lg font-semibold">{{ $item['title'] ?? '' }}</h3>
                        <p class="text-orange-400">{{ $item['organization'] ?? '' }}</p>
                        <p class="text-gray-500 dark:text-white/40 text-sm mt-1 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $item['period'] ?? '' }}
                        </p>
                        @if(isset($item['description']))
                        <p class="text-gray-500 dark:text-white/50 mt-3 text-sm leading-relaxed">{{ $item['description'] }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
                @elseif($section->section_type === 'skills')
                <div class="flex flex-wrap gap-3">
                    @foreach($section->content as $skill)
                    <span class="px-4 py-2 rounded-full glass text-sm text-gray-600 dark:text-white/60 hover:text-orange-400 hover:border-orange-500/20 transition duration-300">{{ is_array($skill) ? ($skill['name'] ?? $skill) : $skill }}</span>
                    @endforeach
                </div>
                @elseif($section->section_type === 'projects')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($section->content as $project)
                    <div class="glass rounded-2xl p-6 hover:bg-gray-100 dark:hover:bg-white/5 transition duration-300">
                        <h3 class="text-lg font-semibold">{{ $project['title'] ?? '' }}</h3>
                        <p class="text-gray-500 dark:text-white/50 mt-2 text-sm leading-relaxed">{{ $project['description'] ?? '' }}</p>
                        @if(isset($project['link']))
                        <a href="{{ $project['link'] }}" class="text-orange-400 text-sm mt-3 inline-flex items-center hover:underline gap-1">
                            View Project
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                        @endif
                    </div>
                    @endforeach
                </div>
                @elseif($section->section_type === 'social_links')
                <div class="flex flex-wrap gap-3">
                    @foreach($section->content as $link)
                    <a href="{{ $link['url'] ?? '#' }}" class="px-5 py-3 rounded-xl glass hover:bg-gray-100 dark:hover:bg-white/10 hover:border-orange-500/20 transition duration-300 flex items-center gap-2" target="_blank" rel="noopener noreferrer">
                        <span class="text-gray-600 dark:text-white/60">{{ $link['platform'] ?? 'Link' }}</span>
                        <svg class="w-4 h-4 text-gray-400 dark:text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12 animate-slide-up">
            <p class="text-gray-400 dark:text-white/30 text-sm">This portfolio was created with <a href="{{ route('home') }}" class="text-orange-400 hover:underline">NasHub</a></p>
        </div>
    </div>
</section>
@endsection

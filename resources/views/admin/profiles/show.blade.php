@extends('layouts.admin')

@section('page_title', 'Profile: ' . $profile->full_name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="glass-card p-8 animate-scale-in">
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-5">
                @php $avatar = $profile->media->where('file_type', 'avatar')->first(); @endphp
                @if($avatar)
                <img src="{{ $avatar->getUrl() }}" alt="{{ $profile->full_name }}" loading="lazy" class="w-16 h-16 rounded-2xl object-cover border-2 border-orange-500/20">
                @else
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center text-2xl font-bold text-white">
                    {{ substr($profile->full_name, 0, 1) }}
                </div>
                @endif
                <div>
                    <h2 class="text-2xl font-bold">{{ $profile->full_name }}</h2>
                    @if($profile->profession)
                    <p class="text-orange-400 mt-0.5">{{ $profile->profession }}</p>
                    @endif
                </div>
            </div>
            <span class="px-4 py-1.5 rounded-full text-xs font-semibold
                @if($profile->status === 'live') bg-green-500/20 text-green-400
                @elseif($profile->status === 'approved') bg-blue-500/20 text-blue-400
                @elseif($profile->status === 'pending_review') bg-yellow-500/20 text-yellow-400
                @elseif($profile->status === 'suspended') bg-red-500/20 text-red-400
                @else bg-gray-500/20 text-gray-400 @endif">
                {{ ucfirst(str_replace('_', ' ', $profile->status)) }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="glass p-4 rounded-xl">
                <span class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider">Slug</span>
                <p class="font-mono text-gray-800 dark:text-white/80 mt-0.5">{{ $profile->slug }}</p>
            </div>
            <div class="glass p-4 rounded-xl">
                <span class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider">Location</span>
                <p class="text-gray-800 dark:text-white/80 mt-0.5">{{ $profile->location ?? '—' }}</p>
            </div>
            <div class="glass p-4 rounded-xl">
                <span class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider">Phone</span>
                <p class="text-gray-800 dark:text-white/80 mt-0.5">{{ $profile->phone ?? '—' }}</p>
            </div>
            <div class="glass p-4 rounded-xl">
                <span class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider">Portfolio URL</span>
                <p class="mt-0.5">
                    @if($profile->portfolio_url)
                    <a href="{{ $profile->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="text-orange-400 hover:underline text-sm">{{ $profile->portfolio_url }}</a>
                    @else
                    <span class="text-gray-800 dark:text-white/80">—</span>
                    @endif
                </p>
            </div>
        </div>

        @if($profile->bio)
        <div class="mt-6 glass p-5 rounded-xl">
            <span class="text-gray-500 dark:text-white/40 text-xs uppercase tracking-wider">Bio</span>
            <p class="text-gray-800 dark:text-white/80 mt-2 leading-relaxed">{{ $profile->bio }}</p>
        </div>
        @endif
    </div>

    @if($profile->sections->count() > 0)
    <div class="glass-card p-8 animate-scale-in">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-7 bg-gradient-to-b from-orange-500 to-orange-600 rounded-full"></div>
            <h2 class="text-xl font-bold">Sections</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-500/10 text-orange-400">{{ $profile->sections->count() }} total</span>
        </div>

        <div class="space-y-6">
            @foreach($profile->sections->sortBy('order') as $section)
            <div class="glass rounded-2xl p-6">
                <h3 class="text-lg font-semibold capitalize flex items-center gap-2 mb-4">
                    @switch($section->section_type)
                        @case('experience')
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            @break
                        @case('education')
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                            @break
                        @case('skills')
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                            @break
                        @case('projects')
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                            @break
                        @default
                            <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    @endswitch
                    {{ str_replace('_', ' ', $section->section_type) }}
                </h3>

                @php $content = $section->content; @endphp

                @if(in_array($section->section_type, ['experience', 'education']))
                    <div class="space-y-4">
                        @foreach($content as $item)
                        <div class="glass-strong rounded-xl p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h4 class="font-semibold text-gray-800 dark:text-white/90">{{ $item['title'] ?? '' }}</h4>
                                    <p class="text-orange-400 text-sm mt-0.5">{{ $item['organization'] ?? '' }}</p>
                                </div>
                                @if(isset($item['period']))
                                <span class="text-xs text-gray-500 dark:text-white/40 whitespace-nowrap shrink-0">{{ $item['period'] }}</span>
                                @endif
                            </div>
                            @if(isset($item['description']))
                            <p class="text-gray-600 dark:text-white/60 text-sm mt-3 leading-relaxed">{{ $item['description'] }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>

                @elseif($section->section_type === 'skills')
                    <div class="flex flex-wrap gap-2">
                        @foreach($content as $skill)
                        <span class="px-4 py-2 rounded-xl text-sm font-medium bg-orange-500/10 text-orange-400 border border-orange-500/20">{{ is_array($skill) ? ($skill['name'] ?? '') : $skill }}</span>
                        @endforeach
                    </div>

                @elseif($section->section_type === 'projects')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($content as $project)
                        <div class="glass-strong rounded-xl p-5">
                            <h4 class="font-semibold text-gray-800 dark:text-white/90">{{ $project['title'] ?? '' }}</h4>
                            @if(isset($project['description']))
                            <p class="text-gray-600 dark:text-white/60 text-sm mt-2 leading-relaxed">{{ $project['description'] }}</p>
                            @endif
                            @if(isset($project['link']))
                            <a href="{{ $project['link'] }}" target="_blank" rel="noopener noreferrer" class="text-orange-400 text-sm mt-3 inline-flex items-center gap-1 hover:underline">
                                View Project
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            @endif
                        </div>
                        @endforeach
                    </div>

                @elseif($section->section_type === 'social_links')
                    <div class="flex flex-wrap gap-3">
                        @foreach($content as $link)
                        <a href="{{ $link['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="px-5 py-3 rounded-xl glass-strong hover:bg-white/10 transition flex items-center gap-2">
                            <span class="text-gray-800 dark:text-white/80">{{ $link['platform'] ?? 'Link' }}</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                        @endforeach
                    </div>

                @else
                    <pre class="text-sm text-gray-600 dark:text-white/60 overflow-auto">{{ json_encode($content, JSON_PRETTY_PRINT) }}</pre>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($profile->media->count() > 0)
    <div class="glass-card p-8 animate-scale-in">
        <h2 class="text-xl font-bold mb-6">Media Files</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($profile->media as $file)
            <a href="{{ $file->getUrl() }}" download class="glass rounded-xl p-3 block hover:bg-white/5 transition group">
                @if(in_array($file->file_type, ['avatar', 'project_image', 'gallery']))
                <img src="{{ $file->getUrl() }}" alt="{{ $file->original_name }}" loading="lazy" class="w-full h-28 object-cover rounded-lg mb-2">
                @else
                <div class="w-full h-28 rounded-lg mb-2 flex items-center justify-center bg-orange-500/5 group-hover:bg-orange-500/10 transition">
                    <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                @endif
                <p class="text-xs font-medium text-gray-800 dark:text-white/80 truncate group-hover:text-orange-400 transition">{{ $file->original_name }}</p>
                <p class="text-xs text-gray-500 dark:text-white/40 capitalize">{{ str_replace('_', ' ', $file->file_type) }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

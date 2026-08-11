@extends('layouts.admin')

@section('page_title', 'Review Application')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Application Details --}}
    <div class="glass-card p-8 animate-scale-in">
        <div class="flex items-start gap-6">
            @php
                $avatar = $application->profile->media->where('file_type', 'avatar')->first();
            @endphp
            <div class="flex-shrink-0">
                @if($avatar)
                <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-orange-500/20 shadow-lg">
                    <img src="{{ $avatar->getUrl() }}" alt="{{ $application->profile->full_name }}" class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center shadow-lg">
                    <span class="text-3xl font-bold text-white">{{ substr($application->profile->full_name, 0, 1) }}</span>
                </div>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold">{{ $application->profile->full_name }}</h2>
                        <p class="text-orange-400 mt-0.5">{{ $application->profile->profession ?? 'No profession set' }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap
                        @if($application->status === 'submitted') bg-yellow-500/20 text-yellow-400
                        @elseif($application->status === 'approved') bg-blue-500/20 text-blue-400
                        @elseif($application->status === 'published') bg-green-500/20 text-green-400
                        @elseif($application->status === 'rejected') bg-red-500/20 text-red-400
                        @elseif($application->status === 'revision_requested') bg-orange-500/20 text-orange-400
                        @else bg-gray-500/20 text-gray-400 @endif">
                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>
                <div class="flex flex-wrap gap-x-6 gap-y-1 mt-3 text-sm text-gray-500 dark:text-white/50">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ $application->user->email }}
                    </span>
                    @if($application->profile->location)
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $application->profile->location }}
                    </span>
                    @endif
                    @if($application->profile->phone)
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $application->profile->phone }}
                    </span>
                    @endif
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $application->submitted_at?->format('d M Y') ?? '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Profile Content --}}
    <div class="glass-card p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-7 bg-gradient-to-b from-orange-500 to-orange-600 rounded-full"></div>
            <h2 class="text-xl font-bold">Profile Information</h2>
        </div>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50 text-xs">Full Name</dt><dd class="font-medium mt-0.5">{{ $application->profile->full_name }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50 text-xs">Profession</dt><dd class="font-medium mt-0.5">{{ $application->profile->profession ?? '-' }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50 text-xs">Email</dt><dd class="font-medium mt-0.5">{{ $application->user->email }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50 text-xs">Location</dt><dd class="font-medium mt-0.5">{{ $application->profile->location ?? '-' }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50 text-xs">Phone</dt><dd class="font-medium mt-0.5">{{ $application->profile->phone ?? '-' }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50 text-xs">Domain Type</dt><dd class="font-medium mt-0.5 capitalize">{{ $application->profile->domain_type ?? '-' }}</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50 text-xs">Portfolio URL</dt><dd class="font-medium mt-0.5">@if($application->profile->portfolio_url)<a href="{{ $application->profile->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="text-orange-400 hover:underline">{{ $application->profile->portfolio_url }}</a>@else-@endif</dd></div>
            <div class="glass rounded-xl p-3"><dt class="text-gray-500 dark:text-white/50 text-xs">Profile Slug</dt><dd class="font-medium mt-0.5">{{ $application->profile->slug }}</dd></div>
        </dl>
        @if($application->profile->bio)
        <div class="glass rounded-xl p-4 mt-4">
            <dt class="text-gray-500 dark:text-white/50 text-xs">Bio</dt>
            <dd class="mt-2 text-gray-700 dark:text-white/70 text-sm">{{ $application->profile->bio }}</dd>
        </div>
        @endif
    </div>

    {{-- Design Preferences --}}
    @if($application->design_preferences)
    @php $dp = $application->design_preferences; @endphp
    <div class="glass-card p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-7 bg-gradient-to-b from-purple-500 to-purple-600 rounded-full"></div>
            <h2 class="text-xl font-bold">Design Preferences</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
            @if(!empty($dp['website_type']))
            <div class="glass rounded-xl p-3">
                <dt class="text-gray-500 dark:text-white/50 text-xs">Website Type</dt>
                <dd class="font-medium mt-0.5 capitalize">{{ str_replace('_', ' ', $dp['website_type']) }}</dd>
            </div>
            @endif
            @if(!empty($dp['primary_color']))
            <div class="glass rounded-xl p-3">
                <dt class="text-gray-500 dark:text-white/50 text-xs">Primary Color</dt>
                <dd class="font-medium mt-0.5 flex items-center gap-2">
                    <span class="inline-block w-5 h-5 rounded-md border border-white/10" style="background: {{ $dp['primary_color'] }}"></span>
                    <span class="font-mono text-xs">{{ $dp['primary_color'] }}</span>
                </dd>
            </div>
            @endif
            @if(!empty($dp['layout_style']))
            <div class="glass rounded-xl p-3">
                <dt class="text-gray-500 dark:text-white/50 text-xs">Layout Style</dt>
                <dd class="font-medium mt-0.5 capitalize">{{ $dp['layout_style'] }}</dd>
            </div>
            @endif
            @if(!empty($dp['font_style']))
            <div class="glass rounded-xl p-3">
                <dt class="text-gray-500 dark:text-white/50 text-xs">Font Style</dt>
                <dd class="font-medium mt-0.5 capitalize">{{ str_replace('-', ' ', $dp['font_style']) }}</dd>
            </div>
            @endif
        </div>
        @if(!empty($dp['notes']))
        <div class="glass rounded-xl p-4 mt-3">
            <dt class="text-gray-500 dark:text-white/50 text-xs">Additional Notes</dt>
            <dd class="mt-2 text-gray-700 dark:text-white/70 text-sm">{{ $dp['notes'] }}</dd>
        </div>
        @endif
    </div>
    @endif

    {{-- Profile Sections --}}
    @if($application->profile->sections->count() > 0)
    <div class="glass-card p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-7 bg-gradient-to-b from-orange-500 to-orange-600 rounded-full"></div>
            <h2 class="text-xl font-bold">Profile Sections</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-500/10 text-orange-400">{{ $application->profile->sections->count() }} total</span>
        </div>

        <div class="space-y-6">
            @foreach($application->profile->sections as $section)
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

                @php $content = $section->content ?? []; @endphp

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

    {{-- CV / Resume --}}
    @php
        $cvFile = $application->profile->media->where('file_type', 'cv')->first();
    @endphp
    @if($cvFile)
    <div class="glass-card p-8 animate-slide-up">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-1 h-7 bg-gradient-to-b from-orange-500 to-orange-600 rounded-full"></div>
            <h2 class="text-xl font-bold">CV / Resume</h2>
        </div>
        <p class="text-gray-500 dark:text-white/40 text-sm mb-5">The user's uploaded curriculum vitae or resume document.</p>
        <div class="glass rounded-2xl p-5 flex items-center gap-5">
            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-orange-500/20 to-amber-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="font-medium text-gray-800 dark:text-white/90 truncate">{{ $cvFile->original_name }}</p>
                <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5">{{ round($cvFile->size / 1024, 1) }} KB</p>
            </div>
            <a href="{{ $cvFile->getUrl() }}" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-medium transition flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download CV
            </a>
        </div>
    </div>
    @endif

    {{-- Media / Uploaded Files --}}
    @php
        $nonAvatarMedia = $application->profile->media->reject(fn($m) => $m->file_type === 'avatar');
    @endphp
    @if($nonAvatarMedia->count() > 0)
    <div class="glass-card p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-7 bg-gradient-to-b from-orange-500 to-orange-600 rounded-full"></div>
            <h2 class="text-xl font-bold">Uploaded Files</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-500/10 text-orange-400">{{ $nonAvatarMedia->count() }} files</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($nonAvatarMedia as $file)
            <div class="glass rounded-2xl p-4 flex items-start gap-4">
                @if(in_array($file->mime_type, ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp']))
                <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 bg-white/5">
                    <img src="{{ $file->getUrl() }}" alt="{{ $file->original_name }}" class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-16 h-16 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90 truncate" title="{{ $file->original_name }}">{{ $file->original_name }}</p>
                    <p class="text-xs text-gray-500 dark:text-white/40 mt-0.5 capitalize">{{ str_replace('_', ' ', $file->file_type) }}</p>
                    <p class="text-xs text-gray-400 dark:text-white/30">{{ round($file->size / 1024, 1) }} KB</p>
                    <a href="{{ $file->getUrl() }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs text-orange-400 hover:underline mt-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        View / Download
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Action Section --}}
    <div class="glass-card p-8">
        <h2 class="text-xl font-semibold mb-2">Take Action</h2>

        @if($application->status === 'submitted')
            <p class="text-gray-500 dark:text-white/40 text-sm mb-6">Review the application above. Choose one of the actions below.</p>
            <form method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Admin Notes</label>
                    <textarea name="admin_notes" rows="3" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="Add any internal notes about this decision..."></textarea>
                </div>
                <div class="flex flex-wrap gap-3">
                    <button type="submit" formaction="{{ route('admin.applications.approve', $application->id) }}" class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition font-medium">Approve Application</button>
                    <button type="submit" formaction="{{ route('admin.applications.revision', $application->id) }}" class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition font-medium">Request Revision</button>
                    <button type="submit" formaction="{{ route('admin.applications.reject', $application->id) }}" class="bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition font-medium">Reject</button>
                </div>
            </form>
        @elseif($application->status === 'approved')
            <div class="glass bg-blue-500/10 border-blue-500/20 p-4 rounded-2xl mb-6">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div class="text-sm text-blue-300/80">
                        <p class="font-medium text-blue-300 mb-1">Application Approved</p>
                        <p>This application has been approved. Build the portfolio website, and when it is ready, click the Publish button below to make it live.</p>
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.applications.publish', $application->id) }}">
                @csrf
                <button type="submit" class="bg-orange-500 text-white px-8 py-3 rounded-xl hover:bg-orange-600 transition font-medium text-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    Publish Portfolio — Make It Live
                </button>
            </form>
        @elseif($application->status === 'published')
            <div class="glass bg-green-500/10 border-green-500/20 p-4 rounded-2xl">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div class="text-sm text-green-300/80">
                        <p class="font-medium text-green-300 mb-1">Portfolio is Live</p>
                        <p>This portfolio has been published and is now publicly accessible.</p>
                    </div>
                </div>
            </div>
        @elseif($application->status === 'rejected')
            <div class="glass bg-red-500/10 border-red-500/20 p-4 rounded-2xl">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div class="text-sm text-red-300/80">
                        <p class="font-medium text-red-300 mb-1">Application Rejected</p>
                        @if($application->admin_notes)
                        <p><strong>Notes:</strong> {{ $application->admin_notes }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @elseif($application->status === 'revision_requested')
            <div class="glass bg-orange-500/10 border-orange-500/20 p-4 rounded-2xl">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-orange-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <div class="text-sm text-orange-300/80">
                        <p class="font-medium text-orange-300 mb-1">Revision Requested</p>
                        @if($application->admin_notes)
                        <p><strong>Notes:</strong> {{ $application->admin_notes }}</p>
                        @endif
                        <p class="mt-1">Waiting for the user to make changes and resubmit.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

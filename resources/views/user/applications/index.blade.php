@extends('layouts.user')

@section('page_title', 'Applications')

@section('content')
<div class="space-y-6" x-data="{ appShowGuide: false }">
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-bold">Applications</h2>
                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Track the progress of your portfolio applications</p>
            </div>
            <div class="flex gap-2">
                <button @click="appShowGuide = !appShowGuide" class="btn-secondary text-sm px-4 py-2.5 whitespace-nowrap flex items-center gap-2 group">
                    <svg class="w-4 h-4 group-hover:scale-110 transition-transform" :class="appShowGuide ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    How It Works
                </button>
                @if(!$applications->count() || ($latestApplication && !in_array($latestApplication->status, \App\Models\Application::$activeStatuses, true)))
                <a href="{{ route('user.applications.create') }}" class="btn-primary text-sm px-5 py-2.5 text-center whitespace-nowrap">
                    <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Application
                </a>
                @endif
            </div>
        </div>

        <div x-show="appShowGuide" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="mt-6 pt-6 border-t border-gray-200 dark:border-white/10">
            <div class="space-y-5 text-sm leading-relaxed">
                <p class="text-gray-500 dark:text-white/50 text-xs font-semibold uppercase tracking-wider">How Applications Work</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                        <p class="font-semibold text-blue-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            What is an Application?
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-2">An application tells us <strong>"I am ready, please build my portfolio!"</strong> After you finish your profile (name, bio, skills, projects) and choose a domain plan, you submit an application. Our team then reviews your information and builds your portfolio website for you.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                        <p class="font-semibold text-green-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            When Should I Apply?
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-2">Only submit an application after you have: <strong>1)</strong> Created your profile with name and profession, <strong>2)</strong> Added sections like experience, skills, and projects, <strong>3)</strong> Chosen a domain plan and paid.</p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-gradient-to-br from-orange-500/5 to-amber-500/5 border border-orange-500/10">
                    <p class="font-semibold text-orange-400 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Application Status Flow
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-yellow-500/20">
                            <div class="w-8 h-8 rounded-full bg-yellow-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-yellow-400 text-xs">Submitted</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">We received your application and it is in the queue.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-blue-500/20">
                            <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-blue-400 text-xs">Under Review</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Our team is actively building your portfolio. Takes 2-3 days.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-green-500/20">
                            <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-green-400 text-xs">Approved</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Portfolio is ready! Just one more step to go live.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-green-500/20">
                            <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            </div>
                            <p class="font-semibold text-green-400 text-xs">Live</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Your portfolio is published and publicly accessible!</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 mt-3">
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-purple-500/20">
                            <div class="w-8 h-8 rounded-full bg-purple-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </div>
                            <p class="font-semibold text-purple-400 text-xs">Revision Requested</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">We need you to make some changes. Check the admin notes and fix it.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-red-500/20">
                            <div class="w-8 h-8 rounded-full bg-red-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-red-400 text-xs">Rejected</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Your application could not be approved. Read the reason, fix your profile, and reapply.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($applications->count() > 0)
    <div class="space-y-6">
        @foreach($applications as $app)
        <div class="glass-card p-5 sm:p-6 animate-scale-in">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center
                        @if($app->status === 'published') bg-green-500/10
                        @elseif($app->status === 'approved') bg-blue-500/10
                        @elseif(in_array($app->status, ['submitted', 'under_review'], true)) bg-yellow-500/10
                        @elseif($app->status === 'revision_requested') bg-purple-500/10
                        @else bg-red-500/10 @endif">
                        @if($app->status === 'published')
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        @elseif($app->status === 'approved')
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif(in_array($app->status, ['submitted', 'under_review'], true))
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif($app->status === 'revision_requested')
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        @else
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800 dark:text-white">Application #{{ $app->id }}</h3>
                        <p class="text-xs text-gray-500 dark:text-white/40">{{ $app->submitted_at?->format('d M Y, h:i A') ?? 'No date' }}</p>
                    </div>
                </div>
                <span class="px-3 py-1.5 rounded-full text-xs font-semibold self-start
                    @if($app->status === 'published') bg-green-500/20 text-green-400 border border-green-500/30
                    @elseif($app->status === 'approved') bg-blue-500/20 text-blue-400 border border-blue-500/30
                    @elseif(in_array($app->status, ['submitted', 'under_review'], true)) bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                    @elseif($app->status === 'revision_requested') bg-purple-500/20 text-purple-400 border border-purple-500/30
                    @else bg-red-500/20 text-red-400 border border-red-500/30 @endif">
                    {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                </span>
            </div>

            @php
                $steps = [
                    ['key' => 'submitted', 'label' => 'Submitted', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['key' => 'under_review', 'label' => 'In Review', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['key' => 'approved', 'label' => 'Approved', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['key' => 'published', 'label' => 'Live', 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
                ];

                $currentLevel = $app->status_level;
            @endphp

            <div class="hidden sm:block mb-6">
                <div class="flex items-center justify-between relative">
                    <div class="absolute top-5 left-0 right-0 h-0.5 bg-gray-200 dark:bg-white/5 rounded"></div>
                    @if($currentLevel > 0)
                    <div class="absolute top-5 left-0 h-0.5 bg-gradient-to-r from-orange-500 to-green-500 rounded transition-all duration-500" style="width: {{ ($currentLevel / (count($steps) - 1)) * 100 }}%"></div>
                    @endif

                    @foreach($steps as $index => $step)
                        @php
                            $isCompleted = $index < $currentLevel;
                            $isCurrent = $index === $currentLevel;
                            $isPending = $index > $currentLevel;
                        @endphp
                        <div class="relative flex flex-col items-center flex-1 z-10">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300
                                @if($isCompleted) bg-green-500 text-white shadow-lg shadow-green-500/20
                                @elseif($isCurrent) bg-orange-500 text-white shadow-lg shadow-orange-500/30 ring-4 ring-orange-500/20
                                @elseif($app->status === 'rejected') bg-red-500/20 text-red-400 border border-red-500/30
                                @else bg-gray-200 dark:bg-white/5 text-gray-500 dark:text-white/20 border border-gray-300 dark:border-white/10 @endif">
                                @if($isCompleted)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}"/></svg>
                                @endif
                            </div>
                            <span class="text-xs mt-2.5 font-medium text-center
                                @if($isCompleted || $isCurrent) text-gray-800 dark:text-white/80
                                @else text-gray-500 dark:text-white/30 @endif">
                                {{ $step['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="sm:hidden mb-6 space-y-0">
                @foreach($steps as $index => $step)
                    @php
                        $isCompleted = $index < $currentLevel;
                        $isCurrent = $index === $currentLevel;
                        $isLast = $index === count($steps) - 1;
                    @endphp
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0
                                @if($isCompleted) bg-green-500 text-white
                                @elseif($isCurrent) bg-orange-500 text-white
                                @elseif($app->status === 'rejected') bg-red-500/20 text-red-400 border border-red-500/30
                                @else bg-gray-200 dark:bg-white/5 text-gray-500 dark:text-white/20 border border-gray-300 dark:border-white/10 @endif">
                                @if($isCompleted)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}"/></svg>
                                @endif
                            </div>
                            @if(!$isLast)
                            <div class="w-0.5 h-8 rounded
                                @if($isCompleted) bg-green-500
                                @else bg-gray-200 dark:bg-white/10 @endif"></div>
                            @endif
                        </div>
                        <div class="pb-4">
                            <span class="text-sm font-medium
                                @if($isCompleted || $isCurrent) text-gray-800 dark:text-white/80
                                @else text-gray-500 dark:text-white/30 @endif">
                                {{ $step['label'] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($app->status === 'revision_requested' && $app->admin_notes)
            <div class="mb-5 glass bg-purple-500/10 border border-purple-500/20 rounded-xl p-4">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-purple-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <p class="text-sm font-medium text-purple-700 dark:text-purple-300 mb-1">Admin Feedback</p>
                        <p class="text-sm text-purple-800 dark:text-purple-200/70">{{ $app->admin_notes }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if($app->status === 'rejected' && $app->admin_notes)
            <div class="mb-5 glass bg-red-500/10 border border-red-500/20 rounded-xl p-4">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <p class="text-sm font-medium text-red-700 dark:text-red-300 mb-1">Rejection Reason</p>
                        <p class="text-sm text-red-800 dark:text-red-200/70">{{ $app->admin_notes }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if(in_array($app->status, ['submitted', 'under_review'], true))
            <div class="mb-5 glass bg-yellow-500/10 border border-yellow-500/20 rounded-xl p-4">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <p class="text-sm font-medium text-yellow-700 dark:text-yellow-300 mb-1">In Progress</p>
                        <p class="text-sm text-yellow-800 dark:text-yellow-200/70">Our team is reviewing your application. This usually takes 2 to 3 working days.</p>
                    </div>
                </div>
            </div>
            @endif

            @if($app->status === 'published')
            <div class="mb-5 glass bg-green-500/10 border border-green-500/20 rounded-xl p-4">
                <div class="flex gap-3 flex-col sm:flex-row sm:items-start">
                    <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-green-700 dark:text-green-300 mb-1">Portfolio is Live!</p>
                        <p class="text-sm text-green-800 dark:text-green-200/70 mb-3">Your portfolio is now publicly accessible. Share it with the world!</p>
                        @if($app->profile?->portfolio_url)
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ $app->profile->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="text-xs px-3 py-1.5 rounded-lg bg-green-500/15 text-green-400 font-medium hover:bg-green-500/25 transition">View Portfolio</a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($app->profile->portfolio_url) }}" target="_blank" rel="noopener noreferrer" class="text-xs px-3 py-1.5 rounded-lg bg-blue-500/15 text-blue-400 font-medium hover:bg-blue-500/25 transition">Share on LinkedIn</a>
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode('Check out my portfolio!') }}&url={{ urlencode($app->profile->portfolio_url) }}" target="_blank" rel="noopener noreferrer" class="text-xs px-3 py-1.5 rounded-lg bg-sky-500/15 text-sky-400 font-medium hover:bg-sky-500/25 transition">Share on Twitter</a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-gray-200 dark:border-white/5">
                <a href="{{ route('user.applications.show', $app->id) }}" class="text-sm text-orange-400 hover:text-orange-300 hover:underline font-medium transition">
                    View Details →
                </a>

                @if($app->status === 'submitted' && $app->submitted_at?->diffInMinutes(now()) < 60)
                    <form action="{{ route('user.applications.destroy', $app->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this application?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-400 hover:text-red-300 hover:underline font-medium transition">Cancel Application</button>
                    </form>
                @endif

                @if($app->status === 'revision_requested')
                    <a href="{{ route('user.profile.edit') }}" class="text-sm text-purple-400 hover:text-purple-300 hover:underline font-medium transition">Edit Profile & Resubmit →</a>
                @endif

                @if($app->status === 'rejected')
                    <a href="{{ route('user.profile.edit') }}" class="text-sm text-red-400 hover:text-red-300 hover:underline font-medium transition">Fix Profile & Reapply →</a>
                @endif

                @if($app->status === 'published' && $app->profile?->portfolio_url)
                    <a href="{{ $app->profile->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="text-sm text-green-400 hover:text-green-300 hover:underline font-medium transition">View Portfolio →</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="glass-card p-12 text-center animate-scale-in">
        <div class="w-20 h-20 rounded-2xl bg-gray-800 dark:bg-white/5 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-gray-500 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">No Applications Yet</h3>
        <p class="text-gray-500 dark:text-white/40 max-w-md mx-auto mb-6">Complete your profile with your details, experience, and skills, then submit your application to get your portfolio built.</p>
        <a href="{{ route('user.applications.create') }}" class="btn-primary px-8 py-3">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Submit Your First Application
        </a>
    </div>
    @endif
</div>
@endsection
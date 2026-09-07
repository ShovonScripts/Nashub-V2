@extends('layouts.user')

@section('page_title', 'Support Ticket')

@section('content')
<div class="max-w-5xl mx-auto space-y-6" x-data="{ stShowGuide: false }">
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-orange-500 flex items-center justify-center flex-shrink-0 shadow-lg shadow-orange-500/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h2 class="text-lg sm:text-2xl font-bold text-gray-800 dark:text-white truncate">
                        {{ $supportToken->subject }}
                    </h2>
                </div>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 ml-13">
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-white/40">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                        <span class="font-medium">ID:</span>
                        <span class="font-mono font-semibold text-gray-800 dark:text-white bg-white/60 dark:bg-white/5 px-3 py-1 rounded-lg border border-gray-200 dark:border-white/10">
                            {{ $supportToken->token_number }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-white/40">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>{{ $supportToken->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-white/40">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <span class="capitalize">{{ $supportToken->category }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-white/40">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $supportToken->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
                @if($supportToken->priority == 'low')
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400">Low Priority</span>
                @elseif($supportToken->priority == 'medium')
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400">Medium Priority</span>
                @else
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400">High Priority</span>
                @endif

                <span class="px-3 py-1 rounded-full text-xs font-medium
                    @if($supportToken->status === 'open') bg-blue-500/20 text-blue-400
                    @elseif($supportToken->status === 'in_progress') bg-yellow-500/20 text-yellow-400
                    @elseif($supportToken->status === 'resolved') bg-green-500/20 text-green-400
                    @else bg-gray-500/20 text-gray-400 @endif">
                    {{ ucfirst(str_replace('_', ' ', $supportToken->status)) }}
                </span>

                <button @click="stShowGuide = !stShowGuide" class="btn-secondary text-sm px-3 py-2 flex items-center gap-2 group">
                    <svg class="w-4 h-4 group-hover:scale-110 transition-transform" :class="stShowGuide ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Guide
                </button>
            </div>
        </div>

        <div x-show="stShowGuide" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="mt-6 pt-6 border-t border-gray-200 dark:border-white/10">
            <div class="space-y-4 text-sm leading-relaxed">
                <p class="text-gray-500 dark:text-white/50 text-xs font-semibold uppercase tracking-wider">About This Ticket</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                        <p class="font-semibold text-blue-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Status
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-1">
                            @if($supportToken->status === 'open')
                                Your ticket is open and awaiting a response from our team.
                            @elseif($supportToken->status === 'in_progress')
                                Our team is actively working on your ticket.
                            @elseif($supportToken->status === 'resolved')
                                Your issue has been resolved. You can reply if needed.
                            @else
                                This ticket is closed. No further replies can be sent.
                            @endif
                        </p>
                    </div>
                    <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                        <p class="font-semibold text-green-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Replying
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-1">Add more information or ask follow-up questions by replying to this ticket. You will receive email notifications when the team responds.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                        <p class="font-semibold text-gray-400 dark:text-white/70 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Attachments
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-1">You can attach images, PDFs, or other files to help explain your issue.</p>
                        <p class="text-xs text-gray-500 dark:text-white/40 mt-2">
                            <strong>Limits:</strong> 5MB max per file, JPG/PNG/GIF/PDF/DOC/DOCX/TXT only, max 3 files per message
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between px-1">
        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-white/40">
            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            <span class="font-medium">{{ max(0, $supportToken->replies->count() - 1) }}</span>
            <span>{{ Str::plural('reply', max(0, $supportToken->replies->count() - 1)) }}</span>
        </div>
        <div class="flex items-center gap-2 text-xs text-gray-400 dark:text-white/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Last updated {{ $supportToken->updated_at->diffForHumans() }}</span>
        </div>
    </div>

    <div class="space-y-6 relative">
        <div class="absolute left-1/2 transform -translate-x-1/2 w-0.5 h-full bg-gray-200 dark:bg-white/10 hidden md:block"></div>

        @forelse($supportToken->replies as $reply)
            <div class="flex {{ $reply->sender_type == 'user' ? 'justify-end' : 'justify-start' }} relative">
                <div class="absolute top-3 left-1/2 transform -translate-x-1/2 hidden md:block">
                    <div class="w-4 h-4 rounded-full border-4 border-white dark:border-gray-900 
                        {{ $reply->sender_type == 'user' ? 'bg-orange-500' : 'bg-blue-500' }} 
                        shadow-md">
                    </div>
                </div>

                <div class="max-w-full md:max-w-[45%] {{ $reply->sender_type == 'user' ? 'md:mr-12' : 'md:ml-12' }}">
                    <div class="mb-2 flex items-center gap-2 {{ $reply->sender_type == 'user' ? 'justify-end' : 'justify-start' }}">
                        @if($reply->sender_type == 'admin')
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center flex-shrink-0 shadow-md">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">Support Team</span>
                            <span class="text-xs text-gray-400">(Admin)</span>
                        @else
                            <span class="text-sm font-semibold text-orange-600 dark:text-orange-400">You</span>
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-orange-400 to-orange-600 flex items-center justify-center flex-shrink-0 shadow-md">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                        @endif
                    </div>

                    <div class="relative">
                        <div class="absolute -top-2 {{ $reply->sender_type == 'user' ? 'right-3' : 'left-3' }}">
                            <div class="w-3 h-3 rotate-45
                                {{ $reply->sender_type == 'user'
                                    ? 'bg-orange-500'
                                    : 'bg-white dark:bg-gray-900 border-l border-t border-gray-200 dark:border-white/10'
                                }}">
                            </div>
                        </div>

                        <div class="rounded-2xl px-5 py-4 shadow-lg transition-all hover:shadow-xl
                            {{ $reply->sender_type == 'user'
                                ? 'bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-tr-none'
                                : 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-white/10 rounded-tl-none text-gray-800 dark:text-white'
                            }}">
                            <p class="whitespace-pre-line break-words text-sm leading-relaxed">
                                {{ $reply->message }}
                            </p>

                            @if($reply->attachment_path)
                                <div class="mt-4">
                                    <a href="{{ asset('storage/'.$reply->attachment_path) }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm transition-all duration-200
                                              {{ $reply->sender_type == 'user'
                                                  ? 'bg-white/20 hover:bg-white/30 text-white'
                                                  : 'bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300'
                                              }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                        View Attachment
                                    </a>
                                </div>
                            @endif

                            <div class="mt-3 flex items-center gap-2 text-xs opacity-70 {{ $reply->sender_type == 'user' ? 'justify-end' : 'justify-start' }}">
                                <span>{{ $reply->created_at->format('d M Y') }}</span>
                                <span>•</span>
                                <span>{{ $reply->created_at->format('h:i A') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="glass-card p-12 text-center">
                <div class="w-20 h-20 rounded-2xl bg-gray-800 dark:bg-white/5 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-gray-500 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">No replies yet</h3>
                <p class="text-gray-500 dark:text-white/40 text-sm max-w-sm mx-auto">Your ticket is awaiting a response from our support team. We'll get back to you as soon as possible.</p>
            </div>
        @endforelse
    </div>

    <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('user.support-tokens.index') }}" class="btn-secondary px-6 py-3.5 inline-flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Tickets
        </a>
    </div>

    @if($supportToken->status != 'closed')
    <div class="glass-card p-5 sm:p-6">
        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Reply to Ticket</h3>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-500/5 border border-red-500/20 p-4">
                <ul class="list-disc list-inside text-red-400 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.support-tokens.reply', $supportToken) }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Message</label>
                <textarea name="message" rows="5" required
                    class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30">{{ old('message') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Attachment <span class="text-sm text-gray-500 dark:text-white/40">(Optional)</span></label>
                <input type="file" name="attachment"
                    class="block w-full text-sm text-gray-600 dark:text-gray-300
                    file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                    file:bg-orange-500 file:text-white hover:file:bg-orange-600 cursor-pointer">
            </div>
            <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary inline-flex items-center gap-2 px-6 py-3">
                <span x-show="!submitting">
                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4l16 8-16 8 4-8-4-8z"/></svg>
                    Send Reply
                </span>
                <span x-show="submitting" class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    Sending...
                </span>
            </button>
        </form>
    </div>
    @else
    <div class="glass-card p-5 text-center border-red-500/20 bg-red-500/5">
        <p class="text-red-400 font-medium">This ticket has been closed. You cannot send any more replies.</p>
    </div>
    @endif
</div>
@endsection

@extends('layouts.admin')

@section('page_title', 'Ticket: ' . $supportToken->token_number)

@section('content')
<div class="max-w-5xl mx-auto">

    {{-- Back Button --}}
    <a href="{{ route('admin.support-tokens.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 dark:text-white/50 hover:text-orange-500 transition mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Tickets
    </a>

    {{-- Header Card --}}
    <div class="bg-gradient-to-r from-orange-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-2xl shadow-xl border border-orange-100 dark:border-gray-700 p-6 mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-orange-500 flex items-center justify-center flex-shrink-0 shadow-lg shadow-orange-500/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white truncate">{{ $supportToken->subject }}</h2>
                </div>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 ml-13">
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <span class="font-medium">ID:</span>
                        <span class="font-mono font-semibold text-gray-800 dark:text-white bg-white dark:bg-gray-800 px-3 py-1 rounded-lg border border-gray-200 dark:border-gray-700">{{ $supportToken->token_number }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <span>{{ $supportToken->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <span class="capitalize">{{ $supportToken->category }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <span>{{ $supportToken->updated_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <span class="font-medium">By:</span>
                        <span>{{ $supportToken->user->name }} ({{ $supportToken->user->email }})</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <span class="font-medium">Updated by:</span>
                        <span>{{ $supportToken->updatedBy?->name ?? '—' }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
                @if($supportToken->priority == 'low')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold border border-green-200">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span> Low Priority
                    </span>
                @elseif($supportToken->priority == 'medium')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold border border-yellow-200">
                        <span class="w-2 h-2 rounded-full bg-yellow-500"></span> Medium Priority
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-100 text-red-700 text-xs font-semibold border border-red-200 animate-pulse">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span> High Priority
                    </span>
                @endif

                @if($supportToken->status == 'open')
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold border border-blue-200">
                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span> Open
                    </span>
                @elseif($supportToken->status == 'in_progress')
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold border border-yellow-200">
                        <span class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></span> In Progress
                    </span>
                @elseif($supportToken->status == 'resolved')
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-green-100 text-green-700 text-sm font-semibold border border-green-200">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span> Resolved
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-gray-100 text-gray-700 text-sm font-semibold border border-gray-200">
                        <span class="w-2 h-2 rounded-full bg-gray-500"></span> Closed
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Status Management --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 mb-8">
        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Update Status</h3>
        <form action="{{ route('admin.support-tokens.status', $supportToken) }}" method="POST" class="flex flex-wrap items-center gap-3">
            @csrf
            <select name="status" class="rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white px-4 py-2.5 text-sm">
                <option value="open" {{ $supportToken->status === 'open' ? 'selected' : '' }}>Open</option>
                <option value="in_progress" {{ $supportToken->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="resolved" {{ $supportToken->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="closed" {{ $supportToken->status === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
            <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-medium transition shadow-lg shadow-orange-500/20">
                Update Status
            </button>
        </form>
    </div>

    {{-- Conversation Stats --}}
    <div class="flex items-center justify-between mb-6 px-1">
        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <span class="font-medium">{{ max(0, $supportToken->replies->count() - 1) }}</span>
            <span>{{ Str::plural('reply', max(0, $supportToken->replies->count() - 1)) }}</span>
        </div>
        <div class="flex items-center gap-2 text-xs text-gray-400 dark:text-gray-500">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Last updated {{ $supportToken->updated_at->diffForHumans() }}</span>
        </div>
    </div>

    {{-- Conversation Timeline --}}
    <div class="space-y-6 relative">
        <div class="absolute left-1/2 transform -translate-x-1/2 w-0.5 h-full bg-gray-200 dark:bg-gray-700 hidden md:block"></div>

        @forelse($supportToken->replies as $reply)
            <div class="flex {{ $reply->sender_type == 'admin' ? 'justify-end' : 'justify-start' }} relative">
                <div class="absolute top-3 left-1/2 transform -translate-x-1/2 hidden md:block">
                    <div class="w-4 h-4 rounded-full border-4 border-white dark:border-gray-900
                        {{ $reply->sender_type == 'admin' ? 'bg-orange-500' : 'bg-blue-500' }}
                        shadow-md">
                    </div>
                </div>

                <div class="max-w-full md:max-w-[45%] {{ $reply->sender_type == 'admin' ? 'md:mr-12' : 'md:ml-12' }}">
                    <div class="mb-2 flex items-center gap-2 {{ $reply->sender_type == 'admin' ? 'justify-end' : 'justify-start' }}">
                        @if($reply->sender_type == 'user')
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center flex-shrink-0 shadow-md">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">{{ $supportToken->user->name }}</span>
                            <span class="text-xs text-gray-400">(User)</span>
                        @else
                            <span class="text-sm font-semibold text-orange-600 dark:text-orange-400">You</span>
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-orange-400 to-orange-600 flex items-center justify-center flex-shrink-0 shadow-md">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="relative">
                        <div class="absolute -top-2 {{ $reply->sender_type == 'admin' ? 'right-3' : 'left-3' }}">
                            <div class="w-3 h-3 rotate-45
                                {{ $reply->sender_type == 'admin'
                                    ? 'bg-orange-500'
                                    : 'bg-white dark:bg-gray-900 border-l border-t border-gray-200 dark:border-gray-700'
                                }}">
                            </div>
                        </div>

                        <div class="rounded-2xl px-5 py-4 shadow-lg transition-all hover:shadow-xl
                            {{ $reply->sender_type == 'admin'
                                ? 'bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-tr-none'
                                : 'bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-tl-none text-gray-800 dark:text-white'
                            }}">
                            <p class="whitespace-pre-line break-words text-sm leading-relaxed">{{ $reply->message }}</p>

                            @if($reply->attachment_path)
                                <div class="mt-4">
                                    <a href="{{ asset('storage/'.$reply->attachment_path) }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm transition-all duration-200
                                              {{ $reply->sender_type == 'admin'
                                                  ? 'bg-white/20 hover:bg-white/30 text-white'
                                                  : 'bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300'
                                              }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                        </svg>
                                        View Attachment
                                    </a>
                                </div>
                            @endif

                            <div class="mt-3 flex items-center gap-2 text-xs opacity-70 {{ $reply->sender_type == 'admin' ? 'justify-end' : 'justify-start' }}">
                                <span>{{ $reply->created_at->format('d M Y') }}</span>
                                <span>•</span>
                                <span>{{ $reply->created_at->format('h:i A') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-xl border-2 border-dashed border-gray-200 dark:border-gray-700 p-12 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 dark:text-gray-300">No replies yet</h3>
                    <p class="text-sm text-gray-500 mt-2">This ticket is awaiting a response. Reply below.</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Admin Reply Form --}}
    @if($supportToken->status != 'closed')
    <div class="mt-8 bg-white dark:bg-gray-900 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-1">Reply to Ticket</h3>
        <p class="text-sm text-gray-500 dark:text-white/50 mb-5">
            Current status:
            @if($supportToken->status == 'open')
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">Open</span>
            @elseif($supportToken->status == 'in_progress')
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">In Progress</span>
            @elseif($supportToken->status == 'resolved')
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold">Resolved</span>
            @else
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold">Closed</span>
            @endif
            — Replying will move ticket to <span class="font-semibold">In Progress</span>
        </p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-700 p-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.support-tokens.reply', $supportToken) }}" method="POST" enctype="multipart/form-data" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700 dark:text-gray-300">Message</label>
                <textarea name="message" rows="5" required
                    class="w-full rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white p-4 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">{{ old('message') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-gray-700 dark:text-gray-300">Attachment (Optional)</label>
                <input type="file" name="attachment"
                    class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white p-3 text-sm">
            </div>

            <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-semibold transition shadow-lg shadow-orange-500/20">
                <span x-show="!submitting">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4l16 8-16 8 4-8-4-8z"/>
                    </svg>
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
    <div class="mt-8 rounded-xl bg-red-100 border border-red-300 p-5 text-red-700 font-medium">
        This ticket has been closed. No further replies can be sent.
    </div>
    @endif
</div>
@endsection

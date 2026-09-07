@extends('layouts.user')

@section('page_title', 'Support Tickets')

@section('content')
<div class="space-y-6" x-data="{ stShowGuide: false }">
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-bold">Support Tickets</h2>
                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">View and manage your support requests</p>
            </div>
            <div class="flex gap-2">
                <button @click="stShowGuide = !stShowGuide" class="btn-secondary text-sm px-4 py-2.5 whitespace-nowrap flex items-center gap-2 group">
                    <svg class="w-4 h-4 group-hover:scale-110 transition-transform" :class="stShowGuide ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    How It Works
                </button>
                <a href="{{ route('user.support-tokens.create') }}" class="btn-primary text-sm px-5 py-2.5 text-center whitespace-nowrap">
                    <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Ticket
                </a>
            </div>
        </div>

        <div x-show="stShowGuide" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="mt-6 pt-6 border-t border-gray-200 dark:border-white/10">
            <div class="space-y-5 text-sm leading-relaxed">
                <p class="text-gray-500 dark:text-white/50 text-xs font-semibold uppercase tracking-wider">How Support Tickets Work</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                        <p class="font-semibold text-blue-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            What are Support Tickets?
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-2">Support tickets let you <strong>contact our team directly</strong> for help with billing issues, technical problems, account questions, or anything else. Describe your issue and we will respond as soon as possible.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                        <p class="font-semibold text-green-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            When Should I Open a Ticket?
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-2">Open a ticket if you need help with <strong>payments or billing</strong>, are experiencing <strong>technical issues</strong>, have <strong>account questions</strong>, or need <strong>general support</strong>. For portfolio changes, use the Update Requests feature instead.</p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-gradient-to-br from-orange-500/5 to-amber-500/5 border border-orange-500/10">
                    <p class="font-semibold text-orange-400 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Ticket Status Flow
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-blue-500/20">
                            <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="font-semibold text-blue-400 text-xs">Open</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Your ticket has been submitted and is awaiting a response.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-yellow-500/20">
                            <div class="w-8 h-8 rounded-full bg-yellow-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </div>
                            <p class="font-semibold text-yellow-400 text-xs">In Progress</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Our team is actively working on your ticket.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-green-500/20">
                            <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-green-400 text-xs">Resolved</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Your issue has been resolved. No further action needed.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-gray-500/20">
                            <div class="w-8 h-8 rounded-full bg-gray-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-gray-400 text-xs">Closed</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">The ticket is closed. No further replies can be sent.</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                    <p class="font-semibold text-gray-400 dark:text-white/70 flex items-center gap-2 mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Tips for a Fast Response
                    </p>
                    <ul class="space-y-1.5 text-gray-600 dark:text-white/60">
                        <li class="flex items-start gap-2"><span class="text-orange-400 mt-0.5">•</span> Choose the <strong>correct category</strong> so your ticket reaches the right team.</li>
                        <li class="flex items-start gap-2"><span class="text-orange-400 mt-0.5">•</span> Provide <strong>detailed information</strong> about your issue to help us resolve it faster.</li>
                        <li class="flex items-start gap-2"><span class="text-orange-400 mt-0.5">•</span> Attach <strong>screenshots or files</strong> if they help explain the problem.</li>
                        <li class="flex items-start gap-2"><span class="text-orange-400 mt-0.5">•</span> For urgent issues, set the priority to <strong>High</strong>.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @if($tokens->count() > 0)
    <div class="glass-card">
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                        <th class="p-4 sm:px-6 font-medium">Ticket</th>
                        <th class="p-4 sm:px-6 font-medium">Subject</th>
                        <th class="p-4 sm:px-6 font-medium">Category</th>
                        <th class="p-4 sm:px-6 font-medium">Priority</th>
                        <th class="p-4 sm:px-6 font-medium">Status</th>
                        <th class="p-4 sm:px-6 font-medium">Date</th>
                        <th class="p-4 sm:px-6 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tokens as $token)
                    <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-50 dark:hover:bg-white/5 transition">
                        <td class="p-4 sm:px-6 font-mono font-semibold text-sm">{{ $token->token_number }}</td>
                        <td class="p-4 sm:px-6 text-sm max-w-xs truncate">{{ $token->subject }}</td>
                        <td class="p-4 sm:px-6 text-sm capitalize">{{ $token->category }}</td>
                        <td class="p-4 sm:px-6">
                            @if($token->priority === 'low')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400">Low</span>
                            @elseif($token->priority === 'medium')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400">Medium</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400">High</span>
                            @endif
                        </td>
                        <td class="p-4 sm:px-6">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($token->status === 'open') bg-blue-500/20 text-blue-400
                                @elseif($token->status === 'in_progress') bg-yellow-500/20 text-yellow-400
                                @elseif($token->status === 'resolved') bg-green-500/20 text-green-400
                                @else bg-gray-500/20 text-gray-400 @endif">
                                {{ ucfirst(str_replace('_', ' ', $token->status)) }}
                            </span>
                        </td>
                        <td class="p-4 sm:px-6 text-gray-600 dark:text-white/60 text-sm">{{ $token->created_at->format('d M Y') }}</td>
                        <td class="p-4 sm:px-6">
                            <a href="{{ route('user.support-tokens.show', $token->id) }}" class="text-orange-400 hover:underline text-sm font-medium">View →</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="sm:hidden p-4 space-y-3">
            @foreach($tokens as $token)
            <div class="glass rounded-2xl p-4">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-mono font-semibold text-sm">{{ $token->token_number }}</p>
                        <p class="text-xs text-gray-500 dark:text-white/50 mt-0.5">{{ $token->created_at->format('d M Y') }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        @if($token->status === 'open') bg-blue-500/20 text-blue-400
                        @elseif($token->status === 'in_progress') bg-yellow-500/20 text-yellow-400
                        @elseif($token->status === 'resolved') bg-green-500/20 text-green-400
                        @else bg-gray-500/20 text-gray-400 @endif">
                        {{ ucfirst(str_replace('_', ' ', $token->status)) }}
                    </span>
                </div>
                <p class="text-sm font-medium mb-2 truncate">{{ $token->subject }}</p>
                <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-white/50">
                    <span class="capitalize">{{ $token->category }}</span>
                    <span>·</span>
                    @if($token->priority === 'low')
                        <span class="text-green-400">Low</span>
                    @elseif($token->priority === 'medium')
                        <span class="text-yellow-400">Medium</span>
                    @else
                        <span class="text-red-400">High</span>
                    @endif
                </div>
                <div class="flex justify-between items-center pt-3 mt-3 border-t border-gray-200 dark:border-white/5">
                    <a href="{{ route('user.support-tokens.show', $token->id) }}" class="text-orange-400 hover:underline text-sm font-medium">View Ticket →</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="mt-4">
        {{ $tokens->links() }}
    </div>
    @else
    <div class="glass-card p-12 text-center animate-scale-in">
        <div class="w-20 h-20 rounded-2xl bg-gray-800 dark:bg-white/5 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-gray-500 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h8M8 14h5M9 3h6a2 2 0 012 2v1h1a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h1V5a2 2 0 012-2z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">No Support Tickets</h3>
        <p class="text-gray-500 dark:text-white/40 max-w-md mx-auto mb-6">Need help with billing, a technical issue, or have a question? Create a support ticket and our team will get back to you.</p>
        <a href="{{ route('user.support-tokens.create') }}" class="btn-primary px-8 py-3">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Your First Ticket
        </a>
    </div>
    @endif
</div>
@endsection

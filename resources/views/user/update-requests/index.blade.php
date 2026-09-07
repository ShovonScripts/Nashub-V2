@extends('layouts.user')

@section('page_title', 'Updates')

@section('content')
<div class="space-y-6" x-data="{ urShowGuide: false }">
    <div class="glass-card p-5 sm:p-6 animate-scale-in">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-bold">Update Requests</h2>
                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Request changes to your live portfolio</p>
            </div>
            <div class="flex gap-2">
                <button @click="urShowGuide = !urShowGuide" class="btn-secondary text-sm px-4 py-2.5 whitespace-nowrap flex items-center gap-2 group">
                    <svg class="w-4 h-4 group-hover:scale-110 transition-transform" :class="urShowGuide ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    How It Works
                </button>
                <a href="{{ route('user.update-requests.create') }}" class="btn-primary text-sm px-5 py-2.5 text-center whitespace-nowrap">
                    <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Request
                </a>
            </div>
        </div>

        <div x-show="urShowGuide" x-collapse x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="mt-6 pt-6 border-t border-gray-200 dark:border-white/10">
            <div class="space-y-5 text-sm leading-relaxed">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-blue-500/5 border border-blue-500/10">
                        <p class="font-semibold text-blue-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            What are Update Requests?
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-2">Once your portfolio is live, you may want to make changes — like adding a new project, updating your phone number, or changing a photo. Update requests let you <strong>ask our team to make these changes for you</strong>.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-green-500/5 border border-green-500/10">
                        <p class="font-semibold text-green-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Free vs Paid Updates
                        </p>
                        <p class="text-gray-600 dark:text-white/60 mt-2">Your plan includes <strong>1 free update per month</strong>. If you need more than one update in a month, additional updates cost a small fee. Free updates will be automatically applied — no payment needed.</p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-gradient-to-br from-orange-500/5 to-amber-500/5 border border-orange-500/10">
                    <p class="font-semibold text-orange-400 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Status Flow
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-yellow-500/20">
                            <div class="w-8 h-8 rounded-full bg-yellow-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-yellow-400 text-xs">Pending</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Your request is received and waiting to be processed.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-blue-500/20">
                            <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </div>
                            <p class="font-semibold text-blue-400 text-xs">In Progress</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Our team is actively working on your update.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-green-500/20">
                            <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-green-400 text-xs">Completed</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">Your change has been made successfully.</p>
                        </div>
                        <div class="text-center p-3 rounded-xl bg-white/60 dark:bg-white/5 border border-red-500/20">
                            <div class="w-8 h-8 rounded-full bg-red-500 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-red-400 text-xs">Rejected</p>
                            <p class="text-[10px] text-gray-500 dark:text-white/50 mt-1">The update could not be done. Check the reason.</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-gray-500/5 border border-gray-500/10">
                    <p class="font-semibold text-gray-400 dark:text-white/70 flex items-center gap-2 mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        What Can I Request?
                    </p>
                    <ul class="space-y-1.5 text-gray-600 dark:text-white/60">
                        <li class="flex items-start gap-2"><span class="text-orange-400 mt-0.5">•</span> <strong>Content Update</strong> — Change text, update your bio, modify sections.</li>
                        <li class="flex items-start gap-2"><span class="text-orange-400 mt-0.5">•</span> <strong>Image Change</strong> — Replace a photo, add new images, update your avatar.</li>
                        <li class="flex items-start gap-2"><span class="text-orange-400 mt-0.5">•</span> <strong>Layout Change</strong> — Rearrange sections, change colors or styling.</li>
                        <li class="flex items-start gap-2"><span class="text-orange-400 mt-0.5">•</span> <strong>Contact Info</strong> — Update phone number, email, social media links.</li>
                        <li class="flex items-start gap-2"><span class="text-orange-400 mt-0.5">•</span> <strong>New Feature</strong> — Add a new section or feature to your portfolio.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @if($requests->count() > 0)
    <div class="glass-card">
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                        <th class="p-4 sm:px-6 font-medium">Type</th>
                        <th class="p-4 sm:px-6 font-medium">Status</th>
                        <th class="p-4 sm:px-6 font-medium">Date</th>
                        <th class="p-4 sm:px-6 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-50 dark:hover:bg-white/5 transition">
                        <td class="p-4 sm:px-6 capitalize text-sm">{{ str_replace('_', ' ', $req->request_type) }}</td>
                        <td class="p-4 sm:px-6">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($req->status === 'completed') bg-green-500/20 text-green-400
                                @elseif($req->status === 'in_progress') bg-blue-500/20 text-blue-400
                                @elseif($req->status === 'pending') bg-yellow-500/20 text-yellow-400
                                @else bg-red-500/20 text-red-400 @endif">
                                {{ ucfirst(str_replace('_', ' ', $req->status)) }}
                            </span>
                        </td>
                        <td class="p-4 sm:px-6 text-gray-600 dark:text-white/60 text-sm">{{ $req->created_at->format('d M Y') }}</td>
                        <td class="p-4 sm:px-6">
                            <a href="{{ route('user.update-requests.show', $req->id) }}" class="text-orange-400 hover:underline text-sm font-medium">View →</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="sm:hidden p-4 space-y-3">
            @foreach($requests as $req)
            <div class="glass rounded-2xl p-4">
                <div class="flex justify-between items-start mb-2">
                    <span class="capitalize text-sm font-medium">{{ str_replace('_', ' ', $req->request_type) }}</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        @if($req->status === 'completed') bg-green-500/20 text-green-400
                        @elseif($req->status === 'in_progress') bg-blue-500/20 text-blue-400
                        @elseif($req->status === 'pending') bg-yellow-500/20 text-yellow-400
                        @else bg-red-500/20 text-red-400 @endif">
                        {{ ucfirst(str_replace('_', ' ', $req->status)) }}
                    </span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-gray-200 dark:border-white/5">
                    <span class="text-xs text-gray-500 dark:text-white/50">{{ $req->created_at->format('d M Y') }}</span>
                    <a href="{{ route('user.update-requests.show', $req->id) }}" class="text-orange-400 hover:underline text-sm font-medium">View →</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="glass-card p-12 text-center animate-scale-in">
        <div class="w-20 h-20 rounded-2xl bg-gray-800 dark:bg-white/5 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-gray-500 dark:text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">No Update Requests</h3>
        <p class="text-gray-500 dark:text-white/40 max-w-md mx-auto mb-6">Once your portfolio is live, you can request changes here. Your plan includes one free update per month.</p>
        <a href="{{ route('user.update-requests.create') }}" class="btn-primary px-8 py-3">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create Your First Request
        </a>
    </div>
    @endif

    @if($requests->hasPages())
    <div>
        {{ $requests->links() }}
    </div>
    @endif
</div>
@endsection
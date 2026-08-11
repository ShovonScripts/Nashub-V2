@extends('layouts.admin')

@section('page_title', 'Support Tickets')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Support Tickets</h2>
            <p class="text-gray-500 dark:text-white/50">Manage user support requests.</p>
        </div>
    </div>

    {{-- Status Filter Tabs --}}
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.support-tokens.index') }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition
           {{ !request('status') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'bg-white dark:bg-gray-900 text-gray-600 dark:text-white/50 hover:bg-gray-100 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-700' }}">
            All ({{ array_sum($statusCounts) }})
        </a>
        <a href="{{ route('admin.support-tokens.index', ['status' => 'open']) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition
           {{ request('status') === 'open' ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/30' : 'bg-white dark:bg-gray-900 text-gray-600 dark:text-white/50 hover:bg-gray-100 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-700' }}">
            Open ({{ $statusCounts['open'] }})
        </a>
        <a href="{{ route('admin.support-tokens.index', ['status' => 'in_progress']) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition
           {{ request('status') === 'in_progress' ? 'bg-yellow-500 text-white shadow-lg shadow-yellow-500/30' : 'bg-white dark:bg-gray-900 text-gray-600 dark:text-white/50 hover:bg-gray-100 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-700' }}">
            In Progress ({{ $statusCounts['in_progress'] }})
        </a>
        <a href="{{ route('admin.support-tokens.index', ['status' => 'resolved']) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition
           {{ request('status') === 'resolved' ? 'bg-green-500 text-white shadow-lg shadow-green-500/30' : 'bg-white dark:bg-gray-900 text-gray-600 dark:text-white/50 hover:bg-gray-100 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-700' }}">
            Resolved ({{ $statusCounts['resolved'] }})
        </a>
        <a href="{{ route('admin.support-tokens.index', ['status' => 'closed']) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition
           {{ request('status') === 'closed' ? 'bg-gray-700 text-white shadow-lg' : 'bg-white dark:bg-gray-900 text-gray-600 dark:text-white/50 hover:bg-gray-100 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-700' }}">
            Closed ({{ $statusCounts['closed'] }})
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.support-tokens.index') }}" class="flex flex-col sm:flex-row gap-3">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <select name="priority" class="rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-4 py-2.5 text-sm">
            <option value="">All Priorities</option>
            <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
            <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
        </select>
        <select name="category" class="rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-4 py-2.5 text-sm">
            <option value="">All Categories</option>
            <option value="Billing" {{ request('category') === 'Billing' ? 'selected' : '' }}>Billing</option>
            <option value="Technical" {{ request('category') === 'Technical' ? 'selected' : '' }}>Technical</option>
            <option value="Account" {{ request('category') === 'Account' ? 'selected' : '' }}>Account</option>
            <option value="Other" {{ request('category') === 'Other' ? 'selected' : '' }}>Other</option>
        </select>
        <div class="flex-1 relative">
            <input type="text" name="search" placeholder="Search tickets, users, emails..." value="{{ request('search') }}"
                   class="w-full rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-4 py-2.5 pl-10 text-sm">
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-sm font-medium transition">Filter</button>
        @if(request()->anyFilled(['search', 'priority', 'category', 'status']))
            <a href="{{ route('admin.support-tokens.index') }}" class="px-5 py-2.5 border border-gray-300 dark:border-gray-700 rounded-xl text-sm font-medium text-gray-600 dark:text-white/50 hover:bg-gray-100 dark:hover:bg-gray-800 transition">Clear</a>
        @endif
    </form>

    {{-- Tickets Table --}}
    <div class="bg-white dark:bg-gray-900 rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-gray-800/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Ticket</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Priority</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Updated By</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 dark:text-white/40 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($tokens as $token)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-gray-800 dark:text-white">{{ $token->token_number }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                                    {{ substr($token->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $token->user->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-white/40">{{ $token->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-800 dark:text-white max-w-xs truncate">{{ $token->subject }}</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-600 dark:text-white/60">{{ $token->category }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($token->priority === 'low')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-400">Low</span>
                            @elseif($token->priority === 'medium')
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400">Medium</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-400">High</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($token->status === 'open')
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">Open</span>
                            @elseif($token->status === 'in_progress')
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400">In Progress</span>
                            @elseif($token->status === 'resolved')
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-400">Resolved</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 dark:bg-gray-500/10 dark:text-gray-400">Closed</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-white/40">
                            @if($token->updatedBy)
                                {{ $token->updatedBy->name }}
                            @else
                                <span class="text-gray-400 dark:text-white/30">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-white/40">
                            {{ $token->created_at->format('d M Y') }}
                            <br>
                            <span class="text-xs">{{ $token->created_at->format('h:i A') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <a href="{{ route('admin.support-tokens.show', $token) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg text-sm font-medium transition shadow-lg shadow-orange-500/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h8M8 14h5M9 3h6a2 2 0 012 2v1h1a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h1V5a2 2 0 012-2z"/>
                                </svg>
                                <p class="text-lg font-medium text-gray-500 dark:text-white/50">No support tickets found</p>
                                <p class="text-sm text-gray-400 dark:text-white/30 mt-1">Try adjusting your filters.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $tokens->links() }}
    </div>
</div>
@endsection

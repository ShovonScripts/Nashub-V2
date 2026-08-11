@extends('layouts.admin')

@section('page_title', 'Applications')

@section('content')
<div class="glass-card animate-scale-in" x-data="{ selected: [], selectAll: false }">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
            <h2 class="text-xl font-semibold">All Applications</h2>
            <a href="{{ route('admin.applications.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                CSV
            </a>
        </div>
        <form method="GET" class="mt-4 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by user or profile name..." class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white w-full sm:w-64">
            <select name="status" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                <option value="">All statuses</option>
                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="revision_requested" {{ request('status') === 'revision_requested' ? 'selected' : '' }}>Revision Requested</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <button type="submit" class="btn-primary text-sm px-4 py-2">Filter</button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.applications.index') }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition self-center">Clear</a>
            @endif
        </form>
        <form id="bulk-form" method="POST" class="mt-3 flex items-center gap-2" x-show="selected.length > 0" x-cloak>
            @csrf
            <input type="hidden" name="ids" x-bind:value="JSON.stringify(selected)">
            <span class="text-xs text-gray-500 dark:text-white/50" x-text="selected.length + ' selected'"></span>
            <select name="action" class="px-3 py-1.5 glass-input text-xs text-gray-900 dark:text-white">
                <option value="">Bulk action...</option>
                <option value="approve">Approve</option>
                <option value="publish">Publish</option>
                <option value="reject">Reject</option>
            </select>
            <button type="submit" formaction="{{ route('admin.applications.bulk') }}" class="text-xs px-3 py-1.5 btn-primary">Apply</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">
                        <input type="checkbox" @change="selectAll = $el.checked; selected = selectAll ? @js($applications->pluck('id')) : []" class="rounded border-gray-300 dark:border-white/20 text-orange-500 focus:ring-orange-500">
                    </th>
                    <th class="pb-3 px-6 font-medium">User</th>
                    <th class="pb-3 px-6 font-medium">Profile</th>
                    <th class="pb-3 px-6 font-medium">Status</th>
                    <th class="pb-3 px-6 font-medium">Submitted</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                    <td class="py-4 px-6">
                        <input type="checkbox" value="{{ $app->id }}" x-model="selected" class="rounded border-gray-300 dark:border-white/20 text-orange-500 focus:ring-orange-500">
                    </td>
                    <td class="py-4 px-6">{{ $app->user->name }}</td>
                    <td class="py-4 px-6">{{ $app->profile->full_name }}</td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 rounded-full text-xs
                            @if($app->status === 'published') bg-green-500/20 text-green-400
                            @elseif($app->status === 'approved') bg-blue-500/20 text-blue-400
                            @elseif($app->status === 'submitted') bg-yellow-500/20 text-yellow-400
                            @elseif($app->status === 'under_review') bg-blue-500/20 text-blue-400
                            @elseif($app->status === 'revision_requested') bg-purple-500/20 text-purple-400
                            @else bg-red-500/20 text-red-400 @endif">
                            {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $app->submitted_at?->format('d M Y') ?? '-' }}</td>
                    <td class="py-4 px-6">
                        <a href="{{ route('admin.applications.show', $app->id) }}" class="text-indigo-400 hover:underline text-sm">Review</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($applications->hasPages())
    <div class="p-6">
        {{ $applications->links() }}
    </div>
    @endif
</div>
@endsection

@extends('layouts.admin')

@section('page_title', 'Profiles')

@section('content')
<div class="glass-card animate-scale-in" x-data="{ selected: [], selectAll: false }">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
            <h2 class="text-xl font-semibold">All Profiles</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.profiles.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    CSV
                </a>
                <a href="{{ route('admin.profiles.create') }}" class="btn-primary text-sm px-4 py-2">Create Profile</a>
            </div>
        </div>
        <form method="GET" class="mt-4 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or profession..." class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white w-full sm:w-64">
            <select name="status" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                <option value="">All statuses</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="pending_review" {{ request('status') === 'pending_review' ? 'selected' : '' }}>Pending Review</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="live" {{ request('status') === 'live' ? 'selected' : '' }}>Live</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <button type="submit" class="btn-primary text-sm px-4 py-2">Filter</button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.profiles.index') }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition self-center">Clear</a>
            @endif
        </form>
        <form id="bulk-form" method="POST" class="mt-3 flex items-center gap-2" x-show="selected.length > 0" x-cloak>
            @csrf
            <input type="hidden" name="ids" x-bind:value="JSON.stringify(selected)">
            <span class="text-xs text-gray-500 dark:text-white/50" x-text="selected.length + ' selected'"></span>
            <select name="action" class="px-3 py-1.5 glass-input text-xs text-gray-900 dark:text-white">
                <option value="">Bulk action...</option>
                <option value="approve">Approve</option>
                <option value="suspend">Suspend</option>
                <option value="delete">Delete</option>
            </select>
            <button type="submit" formaction="{{ route('admin.profiles.bulk') }}" class="text-xs px-3 py-1.5 btn-primary">Apply</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">
                        <input type="checkbox" @change="selectAll = $el.checked; selected = selectAll ? @js($profiles->pluck('slug')->values()) : []" class="rounded border-gray-300 dark:border-white/20 text-orange-500 focus:ring-orange-500">
                    </th>
                    <th class="pb-3 px-6 font-medium">Name</th>
                    <th class="pb-3 px-6 font-medium">Profession</th>
                    <th class="pb-3 px-6 font-medium">Status</th>
                    <th class="pb-3 px-6 font-medium">User</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($profiles as $profile)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                    <td class="py-4 px-6">
                        <input type="checkbox" value="{{ $profile->slug }}" x-model="selected" class="rounded border-gray-300 dark:border-white/20 text-orange-500 focus:ring-orange-500">
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            @if($profile->showcase_image)
                            <img src="{{ asset('storage/' . $profile->showcase_image) }}" alt="" loading="lazy" class="w-10 h-8 rounded object-cover">
                            @else
                            <div class="w-10 h-8 rounded bg-orange-500/10 flex items-center justify-center text-orange-400 text-xs">N/A</div>
                            @endif
                            <span>{{ $profile->full_name }}</span>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $profile->profession ?? '-' }}</td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 rounded-full text-xs
                            @if($profile->status === 'live') bg-green-500/20 text-green-400
                            @elseif($profile->status === 'pending_review') bg-yellow-500/20 text-yellow-400
                            @elseif($profile->status === 'approved') bg-blue-500/20 text-blue-400
                            @elseif($profile->status === 'suspended') bg-red-500/20 text-red-400
                            @else bg-gray-500/20 text-gray-400 @endif">
                            {{ ucfirst(str_replace('_', ' ', $profile->status)) }}
                        </span>
                        @if($profile->is_featured)
                        <span class="ml-1.5 px-2 py-1 rounded-full text-xs bg-orange-500/20 text-orange-400">Featured</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $profile->user->name }}</td>
                    <td class="py-4 px-6 space-x-3">
                        <a href="{{ route('admin.profiles.show', $profile->slug) }}" class="text-indigo-400 hover:underline text-sm">View</a>
                        <a href="{{ route('admin.profiles.edit', $profile->slug) }}" class="text-blue-400 hover:underline text-sm">Edit</a>
                        @if($profile->portfolio_url)
                        <a href="{{ $profile->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="text-orange-400 hover:underline text-sm">View Portfolio &nearr;</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($profiles->hasPages())
    <div class="p-6">
        {{ $profiles->links() }}
    </div>
    @endif
</div>
@endsection

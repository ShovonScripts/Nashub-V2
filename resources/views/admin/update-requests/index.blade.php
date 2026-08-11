@extends('layouts.admin')

@section('page_title', 'Update Requests')

@section('content')
<div class="glass-card animate-scale-in">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
            <h2 class="text-xl font-semibold">Update Requests</h2>
            <a href="{{ route('admin.update-requests.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                CSV
            </a>
        </div>
        <form method="GET" class="mt-4 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by user or profile..." class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white w-full sm:w-64">
            <select name="status" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                <option value="">All statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <select name="type" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                <option value="">All types</option>
                <option value="update" {{ request('type') === 'update' ? 'selected' : '' }}>Update</option>
            </select>
            <button type="submit" class="btn-primary text-sm px-4 py-2">Filter</button>
            @if(request()->anyFilled(['search', 'status', 'type']))
                <a href="{{ route('admin.update-requests.index') }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition self-center">Clear</a>
            @endif
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">User</th>
                    <th class="pb-3 px-6 font-medium">Type</th>
                    <th class="pb-3 px-6 font-medium">Status</th>
                    <th class="pb-3 px-6 font-medium">Description</th>
                    <th class="pb-3 px-6 font-medium">Date</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $req)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                    <td class="py-4 px-6">{{ $req->user->name }}</td>
                    <td class="py-4 px-6 capitalize">{{ str_replace('_', ' ', $req->request_type) }}</td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 rounded-full text-xs
                            @if($req->status === 'completed') bg-green-500/20 text-green-400
                            @elseif($req->status === 'in_progress') bg-blue-500/20 text-blue-400
                            @elseif($req->status === 'pending') bg-yellow-500/20 text-yellow-400
                            @else bg-red-500/20 text-red-400 @endif">
                            {{ ucfirst(str_replace('_', ' ', $req->status)) }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-sm text-gray-600 dark:text-white/60">{{ Str::limit($req->description, 50) }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $req->created_at->format('d M Y') }}</td>
                    <td class="py-4 px-6 space-x-2">
                        <a href="{{ route('admin.update-requests.show', $req->id) }}" class="text-indigo-400 hover:underline text-sm">View</a>
                        @if($req->status === 'pending')
                        <form action="{{ route('admin.update-requests.in-progress', $req->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-blue-400 hover:underline text-sm">Start</button>
                        </form>
                        @endif
                        @if($req->status === 'in_progress')
                        <form action="{{ route('admin.update-requests.completed', $req->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-green-400 hover:underline text-sm">Complete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($requests->hasPages())
    <div class="p-6">
        {{ $requests->links() }}
    </div>
    @endif
</div>
@endsection

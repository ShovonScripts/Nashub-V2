@extends('layouts.admin')

@section('page_title', 'Users')

@section('content')
<div class="glass-card animate-scale-in">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
            <h2 class="text-xl font-semibold">All Users</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.users.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    CSV
                </a>
                <a href="{{ route('admin.users.create') }}" class="btn-primary text-sm px-4 py-2">Add User</a>
            </div>
        </div>
        <form method="GET" class="mt-4 flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..." class="w-full sm:w-80 px-4 py-2 glass-input text-sm text-gray-900 dark:text-white" autofocus>
            <button type="submit" class="btn-primary text-sm px-4 py-2">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition self-center">Clear</a>
            @endif
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">Name</th>
                    <th class="pb-3 px-6 font-medium">Email</th>
                    <th class="pb-3 px-6 font-medium">Portfolio</th>
                    <th class="pb-3 px-6 font-medium">Joined</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                    <td class="py-4 px-6">{{ $user->name }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $user->email }}</td>
                    <td class="py-4 px-6">
                        @if($user->profile)
                        <span class="px-2 py-1 rounded-full text-xs
                            @if($user->profile->status === 'live') bg-green-500/20 text-green-400
                            @else bg-yellow-500/20 text-yellow-400 @endif">
                            {{ ucfirst(str_replace('_', ' ', $user->profile->status)) }}
                        </span>
                        @else
                        <span class="text-gray-400 dark:text-white/30">No profile</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="py-4 px-6 space-x-3">
                        <a href="{{ route('admin.users.show', $user->id) }}" class="text-indigo-400 hover:underline text-sm">View</a>
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-400 hover:underline text-sm">Edit</a>
                        <form action="{{ route('admin.users.impersonate', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Login as this user? You can switch back from the dashboard.')">
                            @csrf
                            <button type="submit" class="text-amber-400 hover:underline text-sm">Impersonate</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-6">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection

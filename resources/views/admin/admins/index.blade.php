@extends('layouts.admin')

@section('page_title', 'Admins')

@section('content')
<div class="glass-card animate-scale-in">
    <div class="p-6 border-b border-gray-200 dark:border-white/10 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold">All Admins</h2>
            <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Manage admin panel access</p>
        </div>
        <a href="{{ route('admin.admins.create') }}" class="btn-primary text-sm px-4 py-2">Add Admin</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">Name</th>
                    <th class="pb-3 px-6 font-medium">Email</th>
                    <th class="pb-3 px-6 font-medium">Status</th>
                    <th class="pb-3 px-6 font-medium">Joined</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $admin)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-orange-500 flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
                                {{ substr($admin->name, 0, 1) }}
                            </div>
                            <span>{{ $admin->name }}</span>
                            @if($admin->id === auth()->id())
                            <span class="px-2 py-0.5 rounded-full text-xs bg-orange-500/20 text-orange-400">You</span>
                            @endif
                        </div>
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $admin->email }}</td>
                    <td class="py-4 px-6">
                        @if($admin->profile && $admin->profile->status === 'suspended')
                        <span class="px-2 py-1 rounded-full text-xs bg-red-500/20 text-red-400">Disabled</span>
                        @else
                        <span class="px-2 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Active</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $admin->created_at->format('d M Y') }}</td>
                    <td class="py-4 px-6 space-x-3">
                        <a href="{{ route('admin.admins.edit', $admin->id) }}" class="text-blue-400 hover:underline text-sm">Edit</a>
                        @if($admin->id !== auth()->id())
                        <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this admin?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:underline text-sm">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($admins->hasPages())
    <div class="p-6">
        {{ $admins->links() }}
    </div>
    @endif
</div>
@endsection

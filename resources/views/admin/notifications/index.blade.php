@extends('layouts.admin')

@section('page_title', 'Notifications')

@section('content')
<div class="glass-card animate-scale-in">
    <div class="p-6 border-b border-gray-200 dark:border-white/10 flex justify-between items-center">
        <h2 class="text-xl font-semibold">Notifications ({{ $unreadCount }} unread)</h2>
        @if($unreadCount > 0)
        <form action="{{ route('admin.notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="text-indigo-400 hover:underline text-sm">Mark All Read</button>
        </form>
        @endif
    </div>
    <div class="divide-y divide-white/5">
        @forelse($notifications as $notification)
        <div class="p-4 {{ $notification->read_at ? '' : 'bg-indigo-500/5' }} hover:bg-gray-100 dark:hover:bg-white/5 transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-medium">{{ $notification->data['subject'] ?? 'Notification' }}</p>
                    <p class="text-sm text-gray-500 dark:text-white/50 mt-1">{{ $notification->data['message'] ?? '' }}</p>
                    <p class="text-xs text-gray-400 dark:text-white/30 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
                @if(!$notification->read_at)
                <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-indigo-400 text-sm hover:underline">Mark Read</button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <p class="text-gray-500 dark:text-white/50 text-center py-12">No notifications.</p>
        @endforelse
    </div>
    @if($notifications->hasPages())
    <div class="p-6">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection

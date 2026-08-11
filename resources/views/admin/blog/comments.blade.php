@extends('layouts.admin')

@section('page_title', 'Comments - ' . $post->title)

@section('content')
<div class="glass-card animate-scale-in">
    <div class="p-6 border-b border-gray-200 dark:border-white/10 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold">Comments for: {{ $post->title }}</h2>
            <p class="text-sm text-gray-500 dark:text-white/40 mt-1">{{ $post->allComments->count() }} total comments</p>
        </div>
        <a href="{{ route('admin.blog.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-white/50 dark:hover:text-white">&larr; Back to Posts</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">User</th>
                    <th class="pb-3 px-6 font-medium">Comment</th>
                    <th class="pb-3 px-6 font-medium">Status</th>
                    <th class="pb-3 px-6 font-medium">Date</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($post->allComments()->with('user')->latest()->get() as $comment)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                    <td class="py-4 px-6 font-medium">{{ $comment->user->name }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60 max-w-md truncate">{{ $comment->content }}</td>
                    <td class="py-4 px-6">
                        @if($comment->status === 'approved')
                        <span class="px-2 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Approved</span>
                        @else
                        <span class="px-2 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-400">Pending</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $comment->created_at->format('d M Y H:i') }}</td>
                    <td class="py-4 px-6 space-x-3">
                        @if($comment->status !== 'approved')
                        <form action="{{ route('admin.blog.comments.approve', [$post->id, $comment->id]) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-green-400 hover:underline text-sm">Approve</button>
                        </form>
                        @else
                        <form action="{{ route('admin.blog.comments.reject', [$post->id, $comment->id]) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-yellow-400 hover:underline text-sm">Unapprove</button>
                        </form>
                        @endif
                        <form action="{{ route('admin.blog.comments.destroy', [$post->id, $comment->id]) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:underline text-sm" onclick="return confirm('Delete this comment?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 px-6 text-center text-gray-400 dark:text-white/30">No comments yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

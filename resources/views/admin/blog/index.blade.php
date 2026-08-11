@extends('layouts.admin')

@section('page_title', 'Blog Posts')

@section('content')
<div class="glass-card animate-scale-in" x-data="{ selected: [], selectAll: false }">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
            <h2 class="text-xl font-semibold">All Blog Posts</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.blog.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    CSV
                </a>
                <a href="{{ route('admin.blog.create') }}" class="btn-primary text-sm px-4 py-2">New Post</a>
            </div>
        </div>
        <form method="GET" class="mt-4 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title or author..." class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white w-full sm:w-64">
            <select name="status" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                <option value="">All statuses</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
            <button type="submit" class="btn-primary text-sm px-4 py-2">Filter</button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.blog.index') }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition self-center">Clear</a>
            @endif
        </form>
        <form id="bulk-form" method="POST" class="mt-3 flex items-center gap-2" x-show="selected.length > 0" x-cloak>
            @csrf
            <input type="hidden" name="ids" x-bind:value="JSON.stringify(selected)">
            <span class="text-xs text-gray-500 dark:text-white/50" x-text="selected.length + ' selected'"></span>
            <select name="action" class="px-3 py-1.5 glass-input text-xs text-gray-900 dark:text-white">
                <option value="">Bulk action...</option>
                <option value="publish">Publish</option>
                <option value="draft">Move to Draft</option>
                <option value="delete">Delete</option>
            </select>
            <button type="submit" formaction="{{ route('admin.blog.bulk') }}" class="text-xs px-3 py-1.5 btn-primary">Apply</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">
                        <input type="checkbox" @change="selectAll = $el.checked; selected = selectAll ? @js($posts->pluck('id')) : []" class="rounded border-gray-300 dark:border-white/20 text-orange-500 focus:ring-orange-500">
                    </th>
                    <th class="pb-3 px-6 font-medium">Title</th>
                    <th class="pb-3 px-6 font-medium">Author</th>
                    <th class="pb-3 px-6 font-medium">Status</th>
                    <th class="pb-3 px-6 font-medium">Comments</th>
                    <th class="pb-3 px-6 font-medium">Likes</th>
                    <th class="pb-3 px-6 font-medium">Date</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                    <td class="py-4 px-6">
                        <input type="checkbox" value="{{ $post->id }}" x-model="selected" class="rounded border-gray-300 dark:border-white/20 text-orange-500 focus:ring-orange-500">
                    </td>
                    <td class="py-4 px-6 font-medium max-w-xs truncate">{{ $post->title }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $post->author->name }}</td>
                    <td class="py-4 px-6">
                        @if($post->status === 'published')
                        <span class="px-2 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Published</span>
                        @else
                        <span class="px-2 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-400">Draft</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $post->all_comments_count }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $post->likes_count }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $post->created_at->format('d M Y') }}</td>
                    <td class="py-4 px-6 space-x-3">
                        <a href="{{ route('admin.blog.edit', $post->id) }}" class="text-blue-400 hover:underline text-sm">Edit</a>
                        <a href="{{ route('admin.blog.comments', $post->id) }}" class="text-green-400 hover:underline text-sm">Comments</a>
                        @if($post->status === 'published')
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener noreferrer" class="text-purple-400 hover:underline text-sm">View</a>
                        @endif
                        <form action="{{ route('admin.blog.destroy', $post->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:underline text-sm" onclick="return confirm('Delete this post permanently?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-8 px-6 text-center text-gray-400 dark:text-white/30">No blog posts found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

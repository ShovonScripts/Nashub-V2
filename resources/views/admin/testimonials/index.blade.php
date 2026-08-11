@extends('layouts.admin')

@section('page_title', 'Testimonials')

@section('content')
<div class="glass-card animate-scale-in" x-data="{ selected: [], selectAll: false }">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
            <h2 class="text-xl font-semibold">All Testimonials</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.testimonials.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    CSV
                </a>
                <a href="{{ route('admin.testimonials.create') }}" class="btn-primary text-sm px-4 py-2">Add Testimonial</a>
            </div>
        </div>
        <form method="GET" class="mt-4 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by author..." class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white w-full sm:w-64">
            <select name="approved" class="px-4 py-2 glass-input text-sm text-gray-900 dark:text-white">
                <option value="">All</option>
                <option value="1" {{ request('approved') === '1' ? 'selected' : '' }}>Approved</option>
                <option value="0" {{ request('approved') === '0' ? 'selected' : '' }}>Pending</option>
            </select>
            <button type="submit" class="btn-primary text-sm px-4 py-2">Filter</button>
            @if(request()->anyFilled(['search', 'approved']))
                <a href="{{ route('admin.testimonials.index') }}" class="text-sm text-gray-500 dark:text-white/50 hover:text-orange-400 transition self-center">Clear</a>
            @endif
        </form>
        <form id="bulk-form" method="POST" class="mt-3 flex items-center gap-2" x-show="selected.length > 0" x-cloak>
            @csrf
            <input type="hidden" name="ids" x-bind:value="JSON.stringify(selected)">
            <span class="text-xs text-gray-500 dark:text-white/50" x-text="selected.length + ' selected'"></span>
            <select name="action" class="px-3 py-1.5 glass-input text-xs text-gray-900 dark:text-white">
                <option value="">Bulk action...</option>
                <option value="approve">Approve</option>
                <option value="delete">Delete</option>
            </select>
            <button type="submit" formaction="{{ route('admin.testimonials.bulk') }}" class="text-xs px-3 py-1.5 btn-primary">Apply</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">
                        <input type="checkbox" @change="selectAll = $el.checked; selected = selectAll ? @js($testimonials->pluck('id')) : []" class="rounded border-gray-300 dark:border-white/20 text-orange-500 focus:ring-orange-500">
                    </th>
                    <th class="pb-3 px-6 font-medium">Author</th>
                    <th class="pb-3 px-6 font-medium">Content</th>
                    <th class="pb-3 px-6 font-medium">Status</th>
                    <th class="pb-3 px-6 font-medium">Date</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $testimonial)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                    <td class="py-4 px-6">
                        <input type="checkbox" value="{{ $testimonial->id }}" x-model="selected" class="rounded border-gray-300 dark:border-white/20 text-orange-500 focus:ring-orange-500">
                    </td>
                    <td class="py-4 px-6 font-medium">{{ $testimonial->author_name }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60 max-w-xs truncate">{{ Str::limit($testimonial->content, 80) }}</td>
                    <td class="py-4 px-6">
                        @if($testimonial->approved)
                        <span class="px-2 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Approved</span>
                        @else
                        <span class="px-2 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-400">Pending</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $testimonial->created_at->format('d M Y') }}</td>
                    <td class="py-4 px-6 space-x-3">
                        <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" class="text-blue-400 hover:underline text-sm">Edit</a>
                        <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:underline text-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 px-6 text-center text-gray-400 dark:text-white/30">No testimonials found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

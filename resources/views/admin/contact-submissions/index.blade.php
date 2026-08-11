@extends('layouts.admin')

@section('page_title', 'Contact Messages')

@section('content')
<div class="glass-card animate-scale-in">
    <div class="p-6 border-b border-gray-200 dark:border-white/10 flex justify-between items-center">
        <h2 class="text-xl font-semibold">All Contact Messages</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-white/10 text-left text-sm text-gray-500 dark:text-white/40">
                    <th class="pb-3 px-6 font-medium">Name</th>
                    <th class="pb-3 px-6 font-medium">Email</th>
                    <th class="pb-3 px-6 font-medium">Subject</th>
                    <th class="pb-3 px-6 font-medium">Status</th>
                    <th class="pb-3 px-6 font-medium">Date</th>
                    <th class="pb-3 px-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $submission)
                <tr class="border-b border-gray-200 dark:border-white/5 hover:bg-gray-100 dark:hover:bg-white/5 transition {{ is_null($submission->read_at) ? 'bg-orange-500/5' : '' }}">
                    <td class="py-4 px-6 font-medium">{{ $submission->name }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $submission->email }}</td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60 max-w-[200px] truncate">{{ $submission->subject }}</td>
                    <td class="py-4 px-6">
                        @if($submission->replied_at)
                        <span class="px-2 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Replied</span>
                        @elseif($submission->read_at)
                        <span class="px-2 py-1 rounded-full text-xs bg-blue-500/20 text-blue-400">Read</span>
                        @else
                        <span class="px-2 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-400">New</span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-gray-600 dark:text-white/60">{{ $submission->created_at->format('d M Y, H:i') }}</td>
                    <td class="py-4 px-6">
                        <a href="{{ route('admin.contact-submissions.show', $submission->id) }}" class="text-blue-400 hover:underline text-sm">View & Reply</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 px-6 text-center text-gray-400 dark:text-white/30">No contact messages yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($submissions->hasPages())
    <div class="p-4 border-t border-gray-200 dark:border-white/10">
        {{ $submissions->links() }}
    </div>
    @endif
</div>
@endsection

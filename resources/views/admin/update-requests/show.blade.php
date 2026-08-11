@extends('layouts.admin')

@section('page_title', 'Update Request Details')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="glass-card p-8 animate-scale-in">
        <h2 class="text-2xl font-bold mb-6">Update Request Details</h2>

        <div class="space-y-4">
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">User</span>
                <span>{{ $request->user->name }}</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Profile</span>
                <span>{{ $request->profile->full_name }}</span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Type</span>
                <span class="px-3 py-1 rounded-full text-sm
                    @if($request->request_type === 'major_update') bg-yellow-500/20 text-yellow-400
                    @else bg-green-500/20 text-green-400 @endif">
                    {{ ucfirst(str_replace('_', ' ', $request->request_type)) }}
                </span>
            </div>
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Status</span>
                <span class="px-3 py-1 rounded-full text-sm
                    @if($request->status === 'completed') bg-green-500/20 text-green-400
                    @elseif($request->status === 'in_progress') bg-blue-500/20 text-blue-400
                    @elseif($request->status === 'pending') bg-yellow-500/20 text-yellow-400
                    @else bg-red-500/20 text-red-400 @endif">
                    {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                </span>
            </div>
            <div class="pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50 block mb-2">Description</span>
                <p class="text-gray-700 dark:text-white/70">{{ $request->description }}</p>
            </div>
            @if($request->admin_notes)
            <div class="pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50 block mb-2">Admin Notes</span>
                <p class="text-gray-700 dark:text-white/70">{{ $request->admin_notes }}</p>
            </div>
            @endif
            <div class="flex justify-between items-center pb-4 border-b border-gray-200 dark:border-white/10">
                <span class="text-gray-500 dark:text-white/50">Created</span>
                <span>{{ $request->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>
    </div>

    @if($request->status !== 'completed' && $request->status !== 'rejected')
    <div class="glass-card p-8">
        <h2 class="text-xl font-semibold mb-4">Take Action</h2>
        <form method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Admin Notes</label>
                <textarea name="admin_notes" rows="3" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white"></textarea>
            </div>
            <div class="flex gap-4">
                @if($request->status === 'pending')
                <button type="submit" formaction="{{ route('admin.update-requests.in-progress', $request->id) }}" class="btn-primary">Mark In Progress</button>
                @endif
                @if($request->status === 'in_progress')
                <button type="submit" formaction="{{ route('admin.update-requests.completed', $request->id) }}" class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition">Mark Completed</button>
                @endif
                <button type="submit" formaction="{{ route('admin.update-requests.rejected', $request->id) }}" class="bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition">Reject</button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection

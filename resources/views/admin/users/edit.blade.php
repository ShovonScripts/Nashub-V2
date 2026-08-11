@extends('layouts.admin')

@section('page_title', 'Edit User: ' . $user->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-8 animate-scale-in">
        <h2 class="text-2xl font-bold mb-6">Edit User</h2>
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Password <span class="text-gray-500 dark:text-white/40">(leave blank to keep current)</span></label>
                    <input type="password" name="password" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                </div>
            </div>
            <button type="submit" class="btn-primary w-full">Save Changes</button>
        </form>
    </div>
</div>
@endsection

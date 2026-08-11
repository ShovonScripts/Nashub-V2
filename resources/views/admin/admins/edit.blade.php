@extends('layouts.admin')

@section('page_title', 'Edit Admin: ' . $admin->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-8 animate-scale-in">
        <h2 class="text-2xl font-bold mb-2">Edit Admin</h2>
        <p class="text-sm text-gray-500 dark:text-white/40 mb-6">Update admin account details</p>
        <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $admin->name) }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                @error('name')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                @error('email')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Password <span class="text-gray-500 dark:text-white/40">(leave blank to keep current)</span></label>
                    <input type="password" name="password" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                    @error('password')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.admins.index') }}" class="btn-secondary flex-1 text-center">Cancel</a>
                <button type="submit" class="btn-primary flex-1">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('page_title', 'Add Admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-8 animate-scale-in">
        <h2 class="text-2xl font-bold mb-2">Add New Admin</h2>
        <p class="text-sm text-gray-500 dark:text-white/40 mb-6">Create admin account with full panel access</p>
        <form action="{{ route('admin.admins.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                @error('name')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                @error('email')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                    @error('password')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.admins.index') }}" class="btn-secondary flex-1 text-center">Cancel</a>
                <button type="submit" class="btn-primary flex-1">Create Admin</button>
            </div>
        </form>
    </div>
</div>
@endsection

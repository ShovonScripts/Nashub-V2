@extends('layouts.admin')

@section('page_title', 'Create User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-8 animate-scale-in">
        <h2 class="text-2xl font-bold mb-6">Create User</h2>
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white">
                </div>
            </div>
            <button type="submit" class="btn-primary w-full">Create User</button>
        </form>
    </div>
</div>
@endsection

@extends('layouts.user')

@section('page_title', 'Request Update')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass-card p-5 sm:p-8 animate-scale-in">
        <h2 class="text-lg sm:text-2xl font-bold mb-3 sm:mb-4">Request an Update</h2>
        <p class="text-gray-500 dark:text-white/50 text-sm mb-5 sm:mb-6">Need changes to your portfolio? Submit a request below.</p>

        <div class="glass rounded-2xl p-6 border-orange-500/20 bg-orange-500/5 mb-8">
            <h3 class="font-semibold text-orange-400 mb-2">Update Policy</h3>
            <p class="text-sm text-gray-600 dark:text-white/60">Your plan includes <strong>1 free update every month</strong>. Additional updates cost <strong>£{{ number_format(pricing('additional_update', 500) / 100, 2) }} each</strong>.</p>
            <p class="text-xs text-gray-500 dark:text-white/40 mt-2">Examples: Change job title, add a new skill, update social links, upload a new CV.</p>
        </div>

        {{-- Update Requests Guide --}}
        <div class="glass-card p-5 sm:p-6 animate-scale-in mb-6">
            <x-user.guide title="Guide" id="update-request-create">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-user.guide-panel title="What Counts as an Update?" color="blue">
                        Any change to your portfolio content: job title, skills, bio, social links, CV upload, project changes, education updates. Adding new sections is also an update.
                    </x-user.guide-panel>
                    <x-user.guide-panel title="How It Works" color="green">
                        <strong>1.</strong> Describe the changes you need below<br>
                        <strong>2.</strong> Submit your request<br>
                        <strong>3.</strong> Our team reviews and makes the changes<br>
                        <strong>4.</strong> You will be notified when changes go live<br><br>
                        Free updates are processed within 2-3 working days.
                    </x-user.guide-panel>
                </div>
                <x-user.guide-panel title="Tips for Faster Processing" color="gray">
                    • Be specific about what needs changing (old value → new value)<br>
                    • Group related changes in one request to save your free update<br>
                    • Check your profile first — some changes you can make yourself in Edit Profile<br>
                    • One free update per month; additional updates cost £{{ number_format(pricing('additional_update', 500) / 100, 2) }}
                </x-user.guide-panel>
            </x-user.guide>
        </div>

        <form action="{{ route('user.update-requests.store') }}" method="POST" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <input type="hidden" name="request_type" value="update">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Description *</label>
                <textarea name="description" rows="5" required placeholder="Describe the changes you need..." class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-white/30">{{ old('description') }}</textarea>
            </div>
            <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary w-full">
                <span x-show="!submitting">Submit Request</span>
                <span x-show="submitting" class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    Processing...
                </span>
            </button>
        </form>
    </div>
</div>
@endsection

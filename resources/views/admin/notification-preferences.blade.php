@extends('layouts.admin')

@section('page_title', 'Notification Preferences')

@section('content')
<div class="glass-card animate-scale-in max-w-2xl">
    <div class="p-6 border-b border-gray-200 dark:border-white/10">
        <h2 class="text-xl font-semibold">Notification Preferences</h2>
        <p class="text-sm text-gray-500 dark:text-white/50 mt-1">Choose which events you want to be notified about.</p>
    </div>
    <form method="POST" action="{{ route('admin.notification-preferences.update') }}" class="p-6 space-y-4">
        @csrf

        @php
            $fields = [
                'new_user_registered' => 'New User Registered',
                'new_application_submitted' => 'New Application Submitted',
                'new_payment_received' => 'New Payment Received',
                'new_contact_submission' => 'New Contact Form Submission',
                'new_support_ticket' => 'New Support Ticket',
                'new_update_request' => 'New Update Request',
                'profile_pending_review' => 'Profile Pending Review',
                'system_alert' => 'System Alerts',
            ];
        @endphp

        @foreach($fields as $key => $label)
        <label class="flex items-center justify-between p-4 glass rounded-xl hover:bg-black/5 dark:hover:bg-white/5 transition cursor-pointer">
            <span class="text-sm font-medium text-gray-700 dark:text-white/80">{{ $label }}</span>
            <div class="relative">
                <input type="hidden" name="{{ $key }}" value="0">
                <input type="checkbox" name="{{ $key }}" value="1" {{ $prefs->$key ? 'checked' : '' }}
                    class="sr-only peer">
                <div class="w-11 h-6 bg-gray-200 dark:bg-white/10 rounded-full peer peer-checked:bg-orange-500 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
            </div>
        </label>
        @endforeach

        <div class="pt-4">
            <button type="submit" class="btn-primary px-6 py-2.5 text-sm">Save Preferences</button>
        </div>
    </form>
</div>
@endsection

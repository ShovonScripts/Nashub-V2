<x-mail::message>
# Account Access Notice

Hi {{ $user->name }},

An administrator ({{ $admin->name }}) has accessed your account.

This is a standard security notification. If you believe this was done in error, please contact support immediately.

<x-mail::button :url="route('user.dashboard')">
Go to Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }} Team
</x-mail::message>

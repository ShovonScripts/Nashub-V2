<x-mail::message>
# {{ $subject }}

Hi {{ $admin->name }},

{{ $message }}

<x-mail::button :url="route('admin.dashboard')">
Go to Admin Dashboard
</x-mail::button>

Thanks,<br>
{{ config('nashub.company.name') }} System

<x-mail::subcopy>
This is an automated notification from the NasHub admin system.
</x-mail::subcopy>
</x-mail::message>

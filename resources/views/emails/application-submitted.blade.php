<x-mail::message>
# Application Received

Hi {{ $application->user->name }},

Your portfolio application has been successfully submitted.

**Status:** {{ ucfirst(str_replace('_', ' ', $application->status)) }}

Our team will review your application and get back to you within 2-3 working days.

<x-mail::button :url="route('user.applications.index')">
View Application
</x-mail::button>

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subcopy>
{{ config('nashub.company.legal') }}
</x-mail::subcopy>
</x-mail::message>

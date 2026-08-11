<x-mail::message>
# Application Status Update

Hi {{ $application->user->name }},

We're sorry to inform you that your portfolio application has been rejected.

@if($application->admin_notes)
**Admin Notes:** {{ $application->admin_notes }}
@endif

You can update your information and resubmit your application at any time.

<x-mail::button :url="route('user.applications.index')">
View Application
</x-mail::button>

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subcopy>
{{ config('nashub.company.legal') }}
</x-mail::subcopy>
</x-mail::message>

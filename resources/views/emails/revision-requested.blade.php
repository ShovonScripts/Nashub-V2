<x-mail::message>
# Revision Requested

Hi {{ $application->user->name }},

Your portfolio application requires some revisions before it can be approved.

@if($application->admin_notes)
**What needs to be changed:** {{ $application->admin_notes }}
@endif

Please update your information and resubmit your application.

<x-mail::button :url="route('user.profile.edit')">
Edit Your Profile
</x-mail::button>

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subcopy>
{{ config('nashub.company.legal') }}
</x-mail::subcopy>
</x-mail::message>

<x-mail::message>
# Your Portfolio Has Been Approved!

Hi {{ $application->user->name }},

Great news! Your portfolio has been approved and is now live.

**Your Portfolio URL:** {{ $application->profile->portfolio_url }}

You can now share this link on your CV, LinkedIn, and social media.

<x-mail::button :url="$application->profile->portfolio_url">
View Your Portfolio
</x-mail::button>

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subcopy>
{{ config('nashub.company.legal') }}
</x-mail::subcopy>
</x-mail::message>

<x-mail::message>
# Your Portfolio is Now Live!

Hi {{ $application->user->name }},

Your professional portfolio website is now live and ready to share!

**Your Portfolio URL:** {{ $application->profile->portfolio_url }}

## Where to Use Your Portfolio Link:
- LinkedIn profile
- CV / Resume
- Email signature
- Job applications
- Social media profiles

<x-mail::button :url="$application->profile->portfolio_url">
View Your Portfolio
</x-mail::button>

Congratulations on taking this step in your professional journey!

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subcopy>
{{ config('nashub.company.legal') }}
</x-mail::subcopy>
</x-mail::message>

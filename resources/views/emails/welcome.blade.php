<x-mail::message>
# Welcome to NasHub, {{ $user->name }}!

Thank you for joining NasHub. We're excited to help you create a professional online portfolio.

## What's Next?

1. Complete your profile with your details
2. Submit your portfolio application
3. Pay the one-time setup fee (subdomain: £10, custom domain: £12) — includes 3 months free hosting
4. We'll build your portfolio within 2-3 working days

<x-mail::button :url="route('user.dashboard')">
Go to Dashboard
</x-mail::button>

If you have any questions, feel free to contact us.

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subcopy>
{{ config('nashub.company.legal') }}
</x-mail::subcopy>
</x-mail::message>

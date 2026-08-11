<x-mail::message>
# New Reply on Your Support Ticket

Hi {{ $token->user->name }},

Our support team has replied to your ticket **{{ $token->token_number }}**.

**Subject:** {{ $token->subject }}

<x-mail::button :url="route('user.support-tokens.show', $token)">
View Ticket
</x-mail::button>

You can view the full conversation and reply directly from your dashboard.

Thanks,<br>
{{ config('nashub.company.name') }} Support Team

<x-mail::subcopy>
You are receiving this because you have an active support ticket with NasHub.
</x-mail::subcopy>
</x-mail::message>

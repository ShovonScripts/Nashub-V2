<x-mail::message>
# Support Ticket Status Updated

Hi {{ $token->user->name }},

The status of your ticket **{{ $token->token_number }}** has been updated.

**Subject:** {{ $token->subject }}
**Status:** {{ $oldStatus }} → **{{ $newStatus }}**

<x-mail::button :url="route('user.support-tokens.show', $token)">
View Ticket
</x-mail::button>

If you have any questions, feel free to reply directly from your dashboard.

Thanks,<br>
{{ config('nashub.company.name') }} Support Team

<x-mail::subcopy>
You are receiving this because you have an active support ticket with NasHub.
</x-mail::subcopy>
</x-mail::message>

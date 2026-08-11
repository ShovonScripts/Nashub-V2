<x-mail::message>
# Payment Confirmation

Hi {{ $payment->user->name }},

Your payment has been successfully processed.

**Amount:** {{ $payment->getFormattedAmount() }}
**Type:** {{ ucfirst(str_replace('_', ' ', $payment->type)) }}
**Date:** {{ $payment->paid_at->format('d M Y') }}

@if($payment->type === 'setup_fee')
Your portfolio will be built within 2-3 working days.
@endif

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subcopy>
{{ config('nashub.company.legal') }}
</x-mail::subcopy>
</x-mail::message>

<x-mail::message>
# Renewal Reminder

Hi {{ $user->name }},

This is a friendly reminder that your NasHub portfolio hosting renewal is due soon.

@php
    $profile = $user->profile;
    $plan = $profile?->domain_type ?? 'subdomain';
    $pricing = pricing($plan);
@endphp
**Maintenance Fee:** 
@if($plan === 'subdomain')
£{{ number_format($pricing['maintenance_fee'] / 100, 2) }}/year (just £1/month)
@else
£{{ number_format($pricing['maintenance_fee'] / 100, 2) }}/month or £{{ number_format($pricing['maintenance_fee_yearly'] / 100, 2) }}/year
@endif

To keep your portfolio online, please ensure your subscription is active.

<x-mail::button :url="route('user.payments.index')">
Manage Subscription
</x-mail::button>

If you have any questions, feel free to contact us.

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subsource>
{{ config('nashub.company.legal') }}
</x-mail::subsource>
</x-mail::message>

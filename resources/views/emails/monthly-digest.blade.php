<x-mail::message>
# Your Monthly Digest, {{ $user->name }}

Here's a summary of your NasHub portfolio activity this month.

@if($portfolioUrl)
<x-mail::panel>
**Portfolio Views:** {{ number_format($portfolioViews) }} views this month
**Pending Updates:** {{ $pendingUpdates }}
</x-mail::panel>

<x-mail::button :url="$portfolioUrl">
View Your Portfolio
</x-mail::button>
@else
<x-mail::panel>
You haven't created your portfolio yet. Get started today — it takes just 15 minutes.
</x-mail::panel>

<x-mail::button :url="route('user.profile.create')">
Build Your Portfolio
</x-mail::button>
@endif

<x-mail::button :url="route('user.dashboard')">
Go to Dashboard
</x-mail::button>

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subsource>
{{ config('nashub.company.legal') }}
</x-mail::subsource>
</x-mail::message>

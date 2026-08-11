<x-mail::message>
# Update Completed

Hi {{ $updateRequest->user->name }},

Your update request has been completed!

**Type:** {{ ucfirst(str_replace('_', ' ', $updateRequest->request_type)) }}

@if($updateRequest->admin_notes)
**Notes:** {{ $updateRequest->admin_notes }}
@endif

<x-mail::button :url="$updateRequest->profile->portfolio_url">
View Your Portfolio
</x-mail::button>

If you need any further changes, feel free to submit another request.

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subcopy>
{{ config('nashub.company.legal') }}
</x-mail::subcopy>
</x-mail::message>

<x-mail::message>
# Update Request Received

Hi {{ $updateRequest->user->name }},

Your update request has been received and is being processed.

**Type:** {{ ucfirst(str_replace('_', ' ', $updateRequest->request_type)) }}
**Status:** {{ ucfirst(str_replace('_', ' ', $updateRequest->status)) }}

@if($updateRequest->request_type === 'major_update')
A fee of £{{ number_format(pricing('major_update', 1000) / 100, 2) }} will be applied for this major update.
@endif

Our team will work on your request and notify you when it's completed.

<x-mail::button :url="route('user.update-requests.index')">
View Request Status
</x-mail::button>

Thanks,<br>
{{ config('nashub.company.name') }} Team

<x-mail::subcopy>
{{ config('nashub.company.legal') }}
</x-mail::subcopy>
</x-mail::message>

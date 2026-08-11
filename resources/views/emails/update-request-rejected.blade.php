<x-mail::message>
# Update Request Rejected

Hi {{ $updateRequest->user->name }},

Unfortunately, your update request has been rejected.

**Request ID:** #{{ $updateRequest->id }}
**Type:** {{ ucfirst(str_replace('_', ' ', $updateRequest->request_type)) }}
**Status:** {{ ucfirst(str_replace('_', ' ', $updateRequest->status)) }}
**Updated:** {{ $updateRequest->updated_at->format('d M Y H:i') }}

@if($updateRequest->admin_notes)
**Admin Notes:** {{ $updateRequest->admin_notes }}
@endif

If you would like further clarification, please feel free to submit a new request or contact our support team.

<x-mail::button :url="route('user.update-requests.index')">
View Your Requests
</x-mail::button>

Thanks,<br>
{{ config('app.name') }} Team

<x-mail::subcopy>
If you have any questions, please reply to this email or contact our support team.
</x-mail::subcopy>
</x-mail::message>

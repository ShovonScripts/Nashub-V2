<x-mail::message>
# Update Request In Progress

Hi {{ $updateRequest->user->name }},

Your update request is now being processed.

**Request ID:** #{{ $updateRequest->id }}
**Type:** {{ ucfirst(str_replace('_', ' ', $updateRequest->request_type)) }}
**Status:** {{ ucfirst(str_replace('_', ' ', $updateRequest->status)) }}
**Updated:** {{ $updateRequest->updated_at->format('d M Y H:i') }}

@if($updateRequest->admin_notes)
**Admin Notes:** {{ $updateRequest->admin_notes }}
@endif

Our team is working on your request. We will notify you once it's completed.

<x-mail::button :url="route('user.update-requests.index')">
View Your Requests
</x-mail::button>

Thanks,<br>
{{ config('app.name') }} Team

<x-mail::subcopy>
If you have any questions, please reply to this email or contact our support team.
</x-mail::subcopy>
</x-mail::message>

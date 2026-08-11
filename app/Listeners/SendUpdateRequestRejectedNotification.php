<?php

namespace App\Listeners;

use App\Events\UpdateRequestRejected;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class SendUpdateRequestRejectedNotification
{
    public function __construct(private EmailNotificationService $emailService) {}

    public function handle(UpdateRequestRejected $event): void
    {
        try {
            $this->emailService->notifyUserUpdateRequestRejected($event->updateRequest);
        } catch (\Exception $e) {
            Log::error('Email failed (update request rejected): ' . $e->getMessage());
        }
    }
}

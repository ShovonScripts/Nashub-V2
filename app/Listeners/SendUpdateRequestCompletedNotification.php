<?php

namespace App\Listeners;

use App\Events\UpdateRequestCompleted;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class SendUpdateRequestCompletedNotification
{
    public function __construct(private EmailNotificationService $emailService) {}

    public function handle(UpdateRequestCompleted $event): void
    {
        try {
            $this->emailService->notifyUserUpdateRequestCompleted($event->updateRequest);
        } catch (\Exception $e) {
            Log::error('Email failed (update request completed): ' . $e->getMessage());
        }
    }
}

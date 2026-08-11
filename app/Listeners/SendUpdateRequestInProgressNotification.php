<?php

namespace App\Listeners;

use App\Events\UpdateRequestInProgress;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class SendUpdateRequestInProgressNotification
{
    public function __construct(private EmailNotificationService $emailService) {}

    public function handle(UpdateRequestInProgress $event): void
    {
        try {
            $this->emailService->notifyUserUpdateRequestInProgress($event->updateRequest);
        } catch (\Exception $e) {
            Log::error('Email failed (update request in progress): ' . $e->getMessage());
        }
    }
}

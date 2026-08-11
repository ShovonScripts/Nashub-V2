<?php

namespace App\Listeners;

use App\Events\ApplicationRejected;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class SendApplicationRejectedNotification
{
    public function __construct(private EmailNotificationService $emailService) {}

    public function handle(ApplicationRejected $event): void
    {
        try {
            $this->emailService->notifyUserApplicationRejected($event->application);
        } catch (\Exception $e) {
            Log::error('Email failed (application rejected): ' . $e->getMessage());
        }
    }
}

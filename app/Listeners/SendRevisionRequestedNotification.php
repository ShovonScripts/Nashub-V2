<?php

namespace App\Listeners;

use App\Events\RevisionRequested;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class SendRevisionRequestedNotification
{
    public function __construct(private EmailNotificationService $emailService) {}

    public function handle(RevisionRequested $event): void
    {
        try {
            $this->emailService->notifyUserRevisionRequested($event->application);
        } catch (\Exception $e) {
            Log::error('Email failed (revision requested): ' . $e->getMessage());
        }
    }
}

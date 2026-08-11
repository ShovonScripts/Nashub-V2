<?php

namespace App\Listeners;

use App\Events\ApplicationApproved;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class SendApplicationApprovedNotification
{
    public function __construct(private EmailNotificationService $emailService) {}

    public function handle(ApplicationApproved $event): void
    {
        try {
            $this->emailService->notifyUserApplicationApproved($event->application);
        } catch (\Exception $e) {
            Log::error('Email failed (application approved): ' . $e->getMessage());
        }
    }
}

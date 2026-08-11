<?php

namespace App\Listeners;

use App\Events\ApplicationSubmitted;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class SendApplicationNotifications
{
    public function __construct(private EmailNotificationService $emailService) {}

    public function handle(ApplicationSubmitted $event): void
    {
        $application = $event->application;

        try {
            $this->emailService->notifyUserApplicationSubmitted($application);
        } catch (\Exception $e) {
            Log::error('Email failed (application submitted): ' . $e->getMessage());
        }

        try {
            $this->emailService->notifyAdminNewApplication($application);
        } catch (\Exception $e) {
            Log::error('Email failed (admin new application): ' . $e->getMessage());
        }
    }
}

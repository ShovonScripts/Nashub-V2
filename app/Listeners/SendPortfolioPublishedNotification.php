<?php

namespace App\Listeners;

use App\Events\PortfolioPublished;
use App\Services\EmailNotificationService;
use Illuminate\Support\Facades\Log;

class SendPortfolioPublishedNotification
{
    public function __construct(private EmailNotificationService $emailService) {}

    public function handle(PortfolioPublished $event): void
    {
        try {
            $this->emailService->notifyUserPortfolioLive($event->application);
        } catch (\Exception $e) {
            Log::error('Email failed (portfolio live): ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Listeners;

use App\Services\EmailNotificationService;
use Illuminate\Auth\Events\Verified;

class SendWelcomeEmail
{
    public function handle(Verified $event): void
    {
        app(EmailNotificationService::class)->sendWelcome($event->user);
    }
}

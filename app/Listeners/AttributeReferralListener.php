<?php

namespace App\Listeners;

use App\Services\ReferralService;
use Illuminate\Auth\Events\Registered;

class AttributeReferralListener
{
    public function __construct(private ReferralService $referralService) {}

    public function handle(Registered $event): void
    {
        $user = $event->user;

        $this->referralService->ensureCode($user);
        $this->referralService->attemptAttribution($user, request());
    }
}

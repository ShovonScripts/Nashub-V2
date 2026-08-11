<?php

namespace App\Listeners;

use App\Services\ReferralService;
use Illuminate\Auth\Events\Verified;

class RewardReferrerListener
{
    public function __construct(private ReferralService $referralService) {}

    public function handle(Verified $event): void
    {
        $this->referralService->rewardForVerified($event->user);
    }
}

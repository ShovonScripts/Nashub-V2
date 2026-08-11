<?php

namespace App\Console\Commands;

use App\Services\ReferralService;
use Illuminate\Console\Command;

class FinalizeReferralHolds extends Command
{
    protected $signature = 'referral:finalize-holds';
    protected $description = 'Finalize referral rewards whose verification hold period has elapsed';

    public function handle(ReferralService $referralService): void
    {
        $count = $referralService->finalizeDueReferrals();

        $this->info("Finalized {$count} referral hold(s).");
    }
}

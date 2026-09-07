<?php

use App\Console\Commands\AutoCloseResolvedTickets;
use App\Console\Commands\FinalizeReferralHolds;
use App\Console\Commands\SendMonthlyDigest;
use App\Console\Commands\SendRenewalReminders;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;

Schedule::command(SendRenewalReminders::class)->dailyAt('09:00');
Schedule::command(FinalizeReferralHolds::class)->dailyAt('04:00');
Schedule::command(SendMonthlyDigest::class)->monthlyOn(1, '08:00');

// Database backup — daily at 2am, keeps 7 days
Schedule::command(AutoCloseResolvedTickets::class)->dailyAt('03:00');
Schedule::command('app:database-backup')->dailyAt('02:00')->withoutOverlapping(3600);

// Clean up orphaned images/files no longer referenced by the database (weekly, safe sweep)
Schedule::command('app:cleanup-orphan-files')->weekly()->sundays()->at('03:30')->withoutOverlapping(3600);

// Monitor queue health — log warning if more than 50 jobs are pending
Schedule::call(function () {
    $count = \Illuminate\Support\Facades\DB::table('jobs')->count();
    if ($count > 50) {
        Log::warning("Queue backlog detected: {$count} pending jobs. Check that queue worker is running.");
    }
})->everyFiveMinutes();

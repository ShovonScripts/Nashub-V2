<?php

namespace App\Console\Commands;

use App\Mail\MonthlyDigest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendMonthlyDigest extends Command
{
    protected $signature = 'app:send-monthly-digest';
    protected $description = 'Send monthly engagement digest to all users with portfolio activity summary';

    public function handle()
    {
        $sent = 0;
        $startOfMonth = Carbon::now()->startOfMonth();

        User::with('profile')
            ->withCount(['updateRequests as pending_updates' => function ($q) use ($startOfMonth) {
                $q->where('created_at', '>=', $startOfMonth)
                  ->whereIn('status', ['pending', 'in_progress']);
            }])
            ->chunk(100, function ($users) use (&$sent) {
            foreach ($users as $user) {
                $profile = $user->profile;

                $portfolioViews = $profile ? $profile->views : 0;
                $pendingUpdates = $user->pending_updates;
                $portfolioUrl = $profile?->portfolio_url;

                Mail::to($user->email)->queue(new MonthlyDigest(
                    $user,
                    $portfolioViews,
                    $pendingUpdates,
                    $portfolioUrl,
                ));

                $sent++;
                $this->info("Digest sent to {$user->email}");
            }
        });

        $this->info("Sent {$sent} monthly digest(s).");
    }
}

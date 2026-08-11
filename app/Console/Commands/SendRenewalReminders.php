<?php

namespace App\Console\Commands;

use App\Mail\RenewalReminder;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendRenewalReminders extends Command
{
    protected $signature = 'app:send-renewal-reminders';
    protected $description = 'Send renewal reminders to users whose subscription ends within 7 days';

    public function handle()
    {
        $cutoff = now()->addDays(7);
        $sent = 0;

        User::whereNotNull('stripe_id')->with('subscriptions')->chunk(100, function ($users) use ($cutoff, &$sent) {
            foreach ($users as $user) {
                $subscription = $user->subscriptions->firstWhere('name', 'default');
                if (!$subscription || !$subscription->active()) {
                    continue;
                }

                $endsAt = $subscription->ends_at;
                if (!$endsAt) {
                    continue;
                }

                if ($endsAt->between(now(), $cutoff)) {
                    Mail::to($user->email)->queue(new RenewalReminder($user));
                    $sent++;
                    $this->info("Reminder sent to {$user->email} (ends {$endsAt->format('d M Y')})");
                }
            }
        });

        $this->info("Sent {$sent} renewal reminder(s).");
    }
}

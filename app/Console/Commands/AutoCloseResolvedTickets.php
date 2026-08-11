<?php

namespace App\Console\Commands;

use App\Models\AdminAudit;
use App\Models\SupportToken;
use Illuminate\Console\Command;

class AutoCloseResolvedTickets extends Command
{
    protected $signature = 'app:auto-close-resolved-tickets';
    protected $description = 'Auto-close resolved support tickets after 7 days of inactivity';

    public function handle()
    {
        $cutoff = now()->subDays(7);
        $count = SupportToken::where('status', SupportToken::STATUS_RESOLVED)
            ->where('updated_at', '<=', $cutoff)
            ->update([
                'status' => SupportToken::STATUS_CLOSED,
                'updated_by' => null,
            ]);

        if ($count > 0) {
            AdminAudit::create([
                'user_id' => null,
                'action' => 'auto_close_tickets',
                'model_type' => SupportToken::class,
                'model_id' => null,
                'old_values' => ['status' => 'resolved'],
                'new_values' => ['status' => 'closed', 'count' => $count],
                'ip_address' => null,
                'user_agent' => 'AutoCloseResolvedTickets command',
            ]);
        }

        $this->info("Auto-closed {$count} resolved support ticket(s).");
    }
}

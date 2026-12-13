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
            \Illuminate\Support\Facades\Log::info("AutoCloseResolvedTickets: auto-closed {$count} resolved support ticket(s).");
        }

        $this->info("Auto-closed {$count} resolved support ticket(s).");
    }
}

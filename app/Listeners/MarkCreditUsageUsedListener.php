<?php

namespace App\Listeners;

use App\Events\PaymentCompleted;
use App\Models\ReferralCreditUsage;

class MarkCreditUsageUsedListener
{
    public function handle(PaymentCompleted $event): void
    {
        ReferralCreditUsage::where('payment_id', $event->payment->id)
            ->where('status', ReferralCreditUsage::STATUS_PENDING)
            ->update(['status' => ReferralCreditUsage::STATUS_USED]);
    }
}

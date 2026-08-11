<?php

namespace App\Observers;

use App\Models\Payment;
use App\Services\ReferralCreditService;

class PaymentReferralObserver
{
    public function __construct(
        protected ReferralCreditService $creditService,
    ) {}

    public function deleted(Payment $payment): void
    {
        if ($payment->status !== Payment::STATUS_PENDING) {
            return;
        }

        $this->creditService->releaseForPayment($payment);
    }
}

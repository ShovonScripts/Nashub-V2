<?php

namespace App\Providers;

use App\Models\Payment;
use App\Observers\PaymentReferralObserver;
use Illuminate\Support\ServiceProvider;

class ReferralServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Payment::observe(PaymentReferralObserver::class);
    }
}

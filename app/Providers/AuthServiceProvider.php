<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Payment;
use App\Models\Profile;
use App\Models\SupportToken;
use App\Models\UpdateRequest;
use App\Policies\ApplicationPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\ProfilePolicy;
use App\Policies\SupportTokenPolicy;
use App\Policies\UpdateRequestPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Application::class => ApplicationPolicy::class,
        Payment::class => PaymentPolicy::class,
        Profile::class => ProfilePolicy::class,
        SupportToken::class => SupportTokenPolicy::class,
        UpdateRequest::class => UpdateRequestPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}

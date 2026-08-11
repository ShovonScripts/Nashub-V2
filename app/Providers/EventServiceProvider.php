<?php

namespace App\Providers;

use App\Events\ApplicationApproved;
use App\Events\ApplicationRejected;
use App\Events\ApplicationSubmitted;
use App\Events\PaymentCompleted;
use App\Events\PortfolioPublished;
use App\Events\RevisionRequested;
use App\Events\UpdateRequestCompleted;
use App\Events\UpdateRequestInProgress;
use App\Events\UpdateRequestRejected;
use App\Listeners\AttributeReferralListener;
use App\Listeners\HandlePaymentCompleted;
use App\Listeners\IncrementCouponUsage;
use App\Listeners\MarkCreditUsageUsedListener;
use App\Listeners\RewardReferrerListener;
use App\Listeners\SendApplicationApprovedNotification;
use App\Listeners\SendApplicationNotifications;
use App\Listeners\SendApplicationRejectedNotification;
use App\Listeners\SendPortfolioPublishedNotification;
use App\Listeners\SendRevisionRequestedNotification;
use App\Listeners\SendUpdateRequestCompletedNotification;
use App\Listeners\SendUpdateRequestInProgressNotification;
use App\Listeners\SendUpdateRequestRejectedNotification;
use App\Listeners\SendWelcomeEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
            AttributeReferralListener::class,
        ],
        Verified::class => [
            SendWelcomeEmail::class,
            RewardReferrerListener::class,
        ],
        ApplicationSubmitted::class => [
            SendApplicationNotifications::class,
        ],
        PaymentCompleted::class => [
            HandlePaymentCompleted::class,
            IncrementCouponUsage::class,
            MarkCreditUsageUsedListener::class,
        ],
        PortfolioPublished::class => [
            SendPortfolioPublishedNotification::class,
        ],
        ApplicationApproved::class => [
            SendApplicationApprovedNotification::class,
        ],
        ApplicationRejected::class => [
            SendApplicationRejectedNotification::class,
        ],
        RevisionRequested::class => [
            SendRevisionRequestedNotification::class,
        ],
        UpdateRequestInProgress::class => [
            SendUpdateRequestInProgressNotification::class,
        ],
        UpdateRequestCompleted::class => [
            SendUpdateRequestCompletedNotification::class,
        ],
        UpdateRequestRejected::class => [
            SendUpdateRequestRejectedNotification::class,
        ],
    ];

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}

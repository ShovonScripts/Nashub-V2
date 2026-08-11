<?php

namespace App\Services;

use App\Mail\WelcomeEmail;
use App\Mail\ApplicationSubmitted;
use App\Mail\ApplicationApproved;
use App\Mail\ApplicationRejected;
use App\Mail\RevisionRequested;
use App\Mail\PaymentConfirmation;
use App\Mail\RenewalReminder;
use App\Mail\PortfolioLive;
use App\Mail\UpdateRequestReceived;
use App\Mail\UpdateRequestCompleted;
use App\Mail\UpdateRequestInProgress;
use App\Mail\UpdateRequestRejected;
use App\Mail\AdminNotification;
use App\Models\User;
use App\Models\Application;
use App\Models\UpdateRequest;
use App\Models\AdminNotificationPreference;
use App\Models\SupportToken;
use Illuminate\Support\Facades\Mail;

class EmailNotificationService
{
    private function getAdmins(): iterable
    {
        return \Illuminate\Support\Facades\Cache::remember('admins', 3600, function () {
            return User::where('role', 'admin')->get();
        });
    }

    public function sendWelcome(User $user)
    {
        Mail::to($user->email)->queue(new WelcomeEmail($user));
    }

    public function notifyAdminNewApplication(Application $application)
    {
        foreach ($this->getAdmins() as $admin) {
            Mail::to($admin->email)->queue(new AdminNotification(
                $admin,
                'New Portfolio Application',
                "A new application has been submitted by {$application->user->name}."
            ));
        }
    }

    public function notifyUserApplicationSubmitted(Application $application)
    {
        Mail::to($application->user->email)->queue(new ApplicationSubmitted($application));
    }

    public function notifyUserApplicationApproved(Application $application)
    {
        Mail::to($application->user->email)->queue(new ApplicationApproved($application));
    }

    public function notifyUserApplicationRejected(Application $application)
    {
        Mail::to($application->user->email)->queue(new ApplicationRejected($application));
    }

    public function notifyUserRevisionRequested(Application $application)
    {
        Mail::to($application->user->email)->queue(new RevisionRequested($application));
    }

    public function notifyUserPaymentConfirmed($payment)
    {
        Mail::to($payment->user->email)->queue(new PaymentConfirmation($payment));
    }

    public function notifyUserRenewalReminder(User $user)
    {
        Mail::to($user->email)->queue(new RenewalReminder($user));
    }

    public function notifyUserPortfolioLive(Application $application)
    {
        Mail::to($application->user->email)->queue(new PortfolioLive($application));
    }

    public function notifyAdminUpdateRequest(UpdateRequest $request)
    {
        foreach ($this->getAdmins() as $admin) {
            Mail::to($admin->email)->queue(new AdminNotification(
                $admin,
                'New Update Request',
                "{$request->user->name} has requested a {$request->request_type}."
            ));
        }
    }

    public function notifyUserUpdateRequestReceived(UpdateRequest $request)
    {
        Mail::to($request->user->email)->queue(new UpdateRequestReceived($request));
    }

    public function notifyUserUpdateRequestCompleted(UpdateRequest $request)
    {
        Mail::to($request->user->email)->queue(new UpdateRequestCompleted($request));
    }

    public function notifyUserUpdateRequestInProgress(UpdateRequest $request)
    {
        Mail::to($request->user->email)->queue(new UpdateRequestInProgress($request));
    }

    public function notifyUserUpdateRequestRejected(UpdateRequest $request)
    {
        Mail::to($request->user->email)->queue(new UpdateRequestRejected($request));
    }

    public function notifyAdminNewSupportTicket(SupportToken $token)
    {
        foreach ($this->getAdmins() as $admin) {
            $preference = AdminNotificationPreference::where('admin_id', $admin->id)->first();
            if ($preference && !$preference->new_support_ticket) {
                continue;
            }
            Mail::to($admin->email)->queue(new AdminNotification(
                $admin,
                'New Support Ticket: ' . $token->token_number,
                "{$token->user->name} has created a new support ticket ({$token->token_number}) with priority {$token->priority} in category {$token->category}."
            ));
        }
    }

    public function notifyAdminSupportTicketReply(SupportToken $token)
    {
        foreach ($this->getAdmins() as $admin) {
            $preference = AdminNotificationPreference::where('admin_id', $admin->id)->first();
            if ($preference && !$preference->new_support_ticket) {
                continue;
            }
            Mail::to($admin->email)->queue(new AdminNotification(
                $admin,
                'New Reply: ' . $token->token_number,
                "{$token->user->name} has replied to support ticket {$token->token_number}."
            ));
        }
    }

    public function notifyUserSupportTicketReply(SupportToken $token)
    {
        $token->load('user');
        Mail::to($token->user->email)->queue(new \App\Mail\SupportTicketReply($token));
    }

    public function notifyUserTicketStatusChanged(SupportToken $token, string $oldStatus, string $newStatus)
    {
        $token->load('user');
        Mail::to($token->user->email)->queue(new \App\Mail\SupportTicketStatusChanged($token, $oldStatus, $newStatus));
    }
}

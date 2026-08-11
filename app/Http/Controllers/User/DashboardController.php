<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Referral;
use App\Models\UpdateRequest;
use App\Models\SupportToken;
use App\Services\ReferralCreditService;
use App\Services\ReferralService;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('profile.sections');

        $referralService = app(ReferralService::class);
        $referralCreditService = app(ReferralCreditService::class);

        $referralService->ensureCode($user);

        $referralCode = $user->referral_code;
        $referralLink = route('register', ['ref' => $referralCode]);
        $referralBalance = $referralCreditService->availableBalance($user);
        $referralEnabled = $referralService->enabled();
        $referrals = Referral::where('referrer_user_id', $user->id)
            ->with('referredUser')
            ->latest()
            ->take(20)
            ->get();

        $profile = $user->profile;
        $latestApplication = $user->applications()->latest()->first();
        $recentPayments = $user->payments()->latest()->take(5)->get();
        $pendingUpdateRequests = $user->updateRequests()
            ->whereIn('status', ['pending', 'in_progress'])
            ->count();
        $openTickets = $user->supportTokens()
            ->whereIn('status', ['open', 'in_progress'])
            ->count();
        $recentTickets = $user->supportTokens()
            ->latest()
            ->take(5)
            ->get();

        $totalPortfolioViews = $profile ? $profile->views : 0;

        $hasResume = $user->media()->where('file_type', 'cv')->exists();
        $avatarCount = $user->media()->where('file_type', 'avatar')->count();
        $totalMediaFiles = $user->media()->count();

        $setupFeePaid = $user->payments()
            ->where('type', Payment::TYPE_SETUP_FEE)
            ->where('status', Payment::STATUS_COMPLETED)
            ->exists();

        $hasDomain = $profile && $profile->domain_type && ($profile->slug || $profile->custom_domain);

        $nextPaymentDate = null;
        $subscriptionStatus = 'none';
        $currentPlan = null;
        $maintenanceAmount = null;

        if ($profile && $profile->domain_type) {
            $domainType = $profile->domain_type;
            $pricing = pricing($domainType);
            $currentPlan = $pricing['label'] ?? ucfirst($domainType);
            $maintenanceAmount = $pricing['maintenance_fee'] ?? null;

            $activeSubscription = $user->subscriptions()
                ->where('stripe_status', 'active')
                ->first();

            if ($activeSubscription) {
                $subscriptionStatus = 'active';
                try {
                    $upcoming = $user->upcomingInvoice();
                    $nextPaymentDate = $upcoming ? $upcoming->date() : $activeSubscription->ends_at;
                } catch (\Exception $e) {
                    $nextPaymentDate = $activeSubscription->ends_at;
                }
            } else {
                $lastMaintenance = $user->payments()
                    ->where('type', Payment::TYPE_MAINTENANCE)
                    ->where('status', Payment::STATUS_COMPLETED)
                    ->latest('paid_at')
                    ->first();

                if ($lastMaintenance) {
                    $period = $pricing['maintenance_period'] ?? 'year';
                    $nextPaymentDate = $lastMaintenance->paid_at->add(
                        $period === 'month' ? 1 : 1,
                        $period === 'month' ? 'month' : 'year'
                    );
                } else {
                    $setupPayment = $user->payments()
                        ->where('type', Payment::TYPE_SETUP_FEE)
                        ->where('status', Payment::STATUS_COMPLETED)
                        ->latest('paid_at')
                        ->first();

                    if ($setupPayment) {
                        $freeMonths = $pricing['free_months'] ?? 3;
                        $nextPaymentDate = $setupPayment->paid_at->addMonths($freeMonths);
                    }
                }
            }

            if ($nextPaymentDate && $nextPaymentDate->isPast()) {
                $subscriptionStatus = 'overdue';
            }
        }

        return view('user.dashboard', compact(
            'profile',
            'latestApplication',
            'recentPayments',
            'pendingUpdateRequests',
            'openTickets',
            'recentTickets',
            'totalPortfolioViews',
            'nextPaymentDate',
            'subscriptionStatus',
            'currentPlan',
            'maintenanceAmount',
            'hasResume',
            'avatarCount',
            'totalMediaFiles',
            'setupFeePaid',
            'hasDomain',
            'referralCode',
            'referralLink',
            'referralBalance',
            'referralEnabled',
            'referrals'
        ));
    }
}

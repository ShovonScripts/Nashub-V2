<?php

namespace App\Services;

use App\Models\Referral;
use App\Models\ReferralCredit;
use App\Models\ReferralCreditUsage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReferralService
{
    public function enabled(): bool
    {
        return $this->truthy(Setting::get('referral_enabled', config('referral.enabled', false)));
    }

    public function guardEnabled(string $guard): bool
    {
        return $this->truthy(Setting::get('referral_guard_' . $guard, config('referral.guards.' . $guard, true)));
    }

    public function maxPerMonth(): int
    {
        return (int) Setting::get('referral_max_per_month', config('referral.max_per_month', 5));
    }

    public function holdDays(): int
    {
        return (int) Setting::get('referral_hold_days', config('referral.hold_days', 7));
    }

    public function cookieName(): string
    {
        return (string) config('referral.cookie.name', 'nashub_ref');
    }

    public function generateCode(): string
    {
        $alphabet = (string) config('referral.code.alphabet', '23456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz');
        $length = (int) config('referral.code.length', 10);
        $maxIndex = strlen($alphabet) - 1;

        do {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $alphabet[random_int(0, $maxIndex)];
            }
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

    public function ensureCode(User $user): void
    {
        if (!empty($user->referral_code)) {
            return;
        }

        $user->forceFill(['referral_code' => $this->generateCode()])->save();
    }

    public function referrerForCode(string $code): ?User
    {
        return User::where('referral_code', $code)->first();
    }

    public function attemptAttribution(User $user, Request $request): void
    {
        if (!$this->enabled()) {
            return;
        }

        $code = (string) $request->cookie($this->cookieName());

        if ($code === '') {
            return;
        }

        if (Referral::where('referred_user_id', $user->id)->exists()) {
            return;
        }

        $referrer = $this->referrerForCode($code);

        if (!$referrer || $referrer->id === $user->id) {
            return;
        }

        if ($this->guardEnabled('self_referral') && $this->isSelfReferral($referrer, $user, $request)) {
            return;
        }

        if ($this->guardEnabled('monthly_cap') && $this->hasExceededMonthlyCap($referrer)) {
            return;
        }

        Referral::create([
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $user->id,
            'referral_code' => $code,
            'status' => Referral::STATUS_PENDING_VERIFICATION,
            'registration_ip' => $request->ip(),
            'registration_user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);
    }

    public function isSelfReferral(User $referrer, User $referred, Request $request): bool
    {
        if ($referrer->id === $referred->id) {
            return true;
        }

        if (strtolower($referrer->email) === strtolower($referred->email)) {
            return true;
        }

        $session = DB::table('sessions')
            ->where('user_id', $referrer->id)
            ->orderByDesc('last_activity')
            ->first();

        if (!$session) {
            return false;
        }

        $ip = $request->ip();
        $userAgent = (string) $request->userAgent();

        if ($ip === null || $userAgent === '') {
            return false;
        }

        $ipMatches = $session->ip_address !== null && $session->ip_address === $ip;
        $agentMatches = $session->user_agent !== null && $session->user_agent === $userAgent;

        return $ipMatches && $agentMatches;
    }

    public function hasExceededMonthlyCap(User $referrer): bool
    {
        return $this->monthlyRewardedCount($referrer) >= $this->maxPerMonth();
    }

    public function monthlyRewardedCount(User $referrer): int
    {
        return Referral::where('referrer_user_id', $referrer->id)
            ->whereIn('status', [Referral::STATUS_REWARDED_PENDING_HOLD, Referral::STATUS_REWARDED])
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();
    }

    public function rewardForVerified(User $user): void
    {
        if (!$this->enabled()) {
            return;
        }

        $referral = Referral::where('referred_user_id', $user->id)
            ->where('status', Referral::STATUS_PENDING_VERIFICATION)
            ->latest()
            ->first();

        if (!$referral || !$referral->referrer) {
            return;
        }

        $planType = $referral->referrer->profile?->domain_type ?? 'subdomain';

        $referral->update([
            'status' => Referral::STATUS_REWARDED_PENDING_HOLD,
            'reward_amount' => $this->rewardAmountForPlan($planType),
            'hold_until' => now()->addDays($this->holdDays()),
        ]);
    }

    public function rewardAmountForPlan(string $planType): int
    {
        $plan = pricing($planType) ?? pricing('subdomain');
        $maintenanceFee = (int) ($plan['maintenance_fee'] ?? ($planType === 'custom_domain' ? 500 : 1200));

        if ($planType === 'custom_domain') {
            return $maintenanceFee * 3;
        }

        return (int) round($maintenanceFee / 12 * 3);
    }

    public function availableBalance(User $user): int
    {
        return (int) ReferralCredit::where('user_id', $user->id)
            ->where('status', ReferralCredit::STATUS_AVAILABLE)
            ->sum('remaining');
    }

    public function finalizeDueReferrals(): int
    {
        $due = Referral::where('status', Referral::STATUS_REWARDED_PENDING_HOLD)
            ->where('hold_until', '<=', now())
            ->with('referredUser.profile')
            ->get();

        foreach ($due as $referral) {
            $this->finalizeReferral($referral);
        }

        return $due->count();
    }

    public function finalizeReferral(Referral $referral): void
    {
        if ($referral->is_fraud) {
            $referral->update(['status' => Referral::STATUS_CANCELLED]);
            return;
        }

        $referred = $referral->referredUser;

        $eligible = $referred
            && $referred->email_verified_at !== null
            && (!$referred->profile || $referred->profile->status !== 'suspended');

        if (!$eligible) {
            $referral->update(['status' => Referral::STATUS_EXPIRED]);
            return;
        }

        DB::transaction(function () use ($referral) {
            $referral->update([
                'status' => Referral::STATUS_REWARDED,
                'finalized_at' => now(),
            ]);

            ReferralCredit::create([
                'user_id' => $referral->referrer_user_id,
                'referral_id' => $referral->id,
                'amount' => (int) $referral->reward_amount,
                'remaining' => (int) $referral->reward_amount,
                'status' => ReferralCredit::STATUS_AVAILABLE,
            ]);
        });
    }

    public function adminVoid(Referral $referral, string $reason = null): void
    {
        DB::transaction(function () use ($referral, $reason) {
            if (!in_array($referral->status, [Referral::STATUS_REWARDED_PENDING_HOLD, Referral::STATUS_PENDING_VERIFICATION], true)) {
                return;
            }

            $referral->update([
                'status' => Referral::STATUS_CANCELLED,
                'finalized_at' => now(),
                'fraud_reason' => $reason,
            ]);

            ReferralCredit::where('referral_id', $referral->id)
                ->where('status', ReferralCredit::STATUS_AVAILABLE)
                ->update(['status' => ReferralCredit::STATUS_EXPIRED]);
        });
    }

    public function adminFlagFraud(Referral $referral, string $reason = null): void
    {
        $referral->update([
            'is_fraud' => true,
            'fraud_reason' => $reason,
            'flagged_at' => $referral->flagged_at ?? now(),
        ]);
    }

    public function adminClearFraud(Referral $referral): void
    {
        $referral->update([
            'is_fraud' => false,
            'fraud_reason' => null,
            'flagged_at' => null,
        ]);
    }

    private function truthy(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return in_array($value, [1, '1', true, 'true', 'yes', 'on'], true);
    }
}

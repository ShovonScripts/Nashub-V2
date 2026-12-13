<?php

namespace App\Services;

use App\Actions\Payment\CheckoutResult;
use App\Models\Payment;
use App\Models\Referral;
use App\Models\ReferralCredit;
use App\Models\ReferralCreditUsage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Coupon as StripeCoupon;
use Stripe\Invoice as StripeInvoice;
use Stripe\Stripe as Stripe;

class ReferralCreditService
{
    public function __construct(
        protected ReferralService $referralService,
    ) {}

    public function availableBalance(User $user): int
    {
        return (int) ReferralCredit::where('user_id', $user->id)
            ->where('status', ReferralCredit::STATUS_AVAILABLE)
            ->sum('remaining');
    }

    public function applyToCheckout(User $user, CheckoutResult $result): array
    {
        if (!$this->referralService->enabled() || $result->finalAmount <= 0) {
            return [];
        }

        $credit = min($this->availableBalance($user), $result->finalAmount);

        if ($credit <= 0) {
            return [];
        }

        $this->foldCreditIntoResult($result, $credit);

        return $this->reserve($user, $credit, ReferralCreditUsage::TYPE_CHECKOUT);
    }

    public function applyToInvoice(User $user, array $invoice): bool
    {
        if (!$this->referralService->enabled()) {
            return false;
        }

        $amountDue = $invoice['amount_due'] ?? $invoice['amount_remaining'] ?? 0;

        if ($amountDue <= 0) {
            return false;
        }

        $credit = min($this->availableBalance($user), (int) $amountDue);

        if ($credit <= 0) {
            return false;
        }

        try {
            Stripe::setApiKey(config('cashier.secret'));

            $coupon = StripeCoupon::create([
                'amount_off' => $credit,
                'currency' => $invoice['currency'] ?? Setting::get('currency', config('nashub.currency')),
                'duration' => 'once',
                'max_redemptions' => 1,
                'metadata' => ['nashub_referral_credit' => '1'],
            ]);

            StripeInvoice::update($invoice['id'], [
                'discounts' => [['coupon' => $coupon->id]],
            ]);

            $this->reserve($user, $credit, ReferralCreditUsage::TYPE_INVOICE);

            Log::info('Referral credit applied to Stripe invoice', [
                'invoice_id' => $invoice['id'] ?? null,
                'user_id' => $user->id,
                'credit' => $credit,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to apply referral credit to invoice: ' . $e->getMessage());

            return false;
        }
    }

    protected function foldCreditIntoResult(CheckoutResult $result, int $credit): void
    {
        $result->discountAmount += $credit;
        $result->finalAmount = max(0, $result->finalAmount - $credit);

        $totalRemaining = array_sum(array_map(
            fn ($d) => max(0, ($d['amount'] ?? 0) - ($d['discount_amount'] ?? 0)),
            $result->paymentsData
        ));
        $allocated = 0;
        $count = count($result->paymentsData);

        foreach ($result->paymentsData as $i => &$data) {
            $itemAmount = $data['amount'] ?? 0;
            $itemPayable = max(0, $itemAmount - ($data['discount_amount'] ?? 0));

            $itemShare = ($totalRemaining > 0 && $i < $count - 1)
                ? (int) round($itemPayable * $credit / $totalRemaining)
                : 0;

            if ($i === $count - 1) {
                $itemShare = $credit - $allocated;
            }

            $itemShare = min($itemShare, $itemPayable);
            $allocated += $itemShare;

            $data['discount_amount'] = ($data['discount_amount'] ?? 0) + $itemShare;
            $data['final_amount'] = max(0, $itemAmount - $data['discount_amount']);
        }
        unset($data);
    }

    public function adminAdjustBalance(User $user, int $delta, string $reason = null): void
    {
        if ($delta === 0) {
            return;
        }

        DB::transaction(function () use ($user, $delta, $reason) {
            if ($delta > 0) {
                $referral = Referral::create([
                    'referrer_user_id' => $user->id,
                    'referral_code' => 'ADJ-' . $this->referralService->generateCode(),
                    'status' => Referral::STATUS_REWARDED,
                    'reward_amount' => $delta,
                    'finalized_at' => now(),
                ]);

                ReferralCredit::create([
                    'user_id' => $user->id,
                    'referral_id' => $referral->id,
                    'amount' => $delta,
                    'remaining' => $delta,
                    'status' => ReferralCredit::STATUS_AVAILABLE,
                ]);

                return;
            }

            $toRemove = -$delta;
            $removed = 0;

            $credits = ReferralCredit::where('user_id', $user->id)
                ->where('status', ReferralCredit::STATUS_AVAILABLE)
                ->where('remaining', '>', 0)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($credits as $credit) {
                if ($removed >= $toRemove) {
                    break;
                }

                $take = min($credit->remaining, $toRemove - $removed);
                $credit->remaining -= $take;
                $credit->status = $credit->remaining === 0
                    ? ReferralCredit::STATUS_CONSUMED
                    : ReferralCredit::STATUS_AVAILABLE;
                $credit->save();
                $removed += $take;
            }

            if ($removed < $toRemove) {
                throw new \RuntimeException('Insufficient available referral credit for negative adjustment.');
            }
        });
    }

    public function reserve(User $user, int $amount, string $type): array
    {
        if ($amount <= 0) {
            return [];
        }

        return DB::transaction(function () use ($user, $amount, $type) {
            $credits = ReferralCredit::where('user_id', $user->id)
                ->where('status', ReferralCredit::STATUS_AVAILABLE)
                ->where('remaining', '>', 0)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $remaining = $amount;
            $usages = [];

            foreach ($credits as $credit) {
                if ($remaining <= 0) {
                    break;
                }

                $spend = min($credit->remaining, $remaining);
                $credit->remaining -= $spend;
                $credit->status = $credit->remaining === 0
                    ? ReferralCredit::STATUS_CONSUMED
                    : ReferralCredit::STATUS_AVAILABLE;
                $credit->save();

                $usages[] = ReferralCreditUsage::create([
                    'credit_id' => $credit->id,
                    'amount' => $spend,
                    'type' => $type,
                    'status' => ReferralCreditUsage::STATUS_PENDING,
                ]);

                $remaining -= $spend;
            }

            return $usages;
        });
    }

    public function attachToPayment(array $usages, Payment $payment): void
    {
        foreach ($usages as $usage) {
            $usage->update(['payment_id' => $payment->id]);
        }
    }

    public function finalizeInvoiceUsages(User $user, Payment $payment): void
    {
        $usages = ReferralCreditUsage::where('type', ReferralCreditUsage::TYPE_INVOICE)
            ->where('status', ReferralCreditUsage::STATUS_PENDING)
            ->whereHas('credit', fn ($q) => $q->where('user_id', $user->id))
            ->get();

        foreach ($usages as $usage) {
            $usage->update([
                'payment_id' => $payment->id,
                'status' => ReferralCreditUsage::STATUS_USED,
            ]);
        }
    }

    public function release(array $usages): void
    {
        if (empty($usages)) {
            return;
        }

        DB::transaction(function () use ($usages) {
            foreach ($usages as $usage) {
                $this->releaseUsage($usage);
            }
        });
    }

    public function releaseForPayment(Payment $payment): void
    {
        $usages = ReferralCreditUsage::where('payment_id', $payment->id)
            ->where('status', ReferralCreditUsage::STATUS_PENDING)
            ->get();

        $this->release($usages->all());
    }

    protected function releaseUsage(ReferralCreditUsage $usage): void
    {
        if ($usage->status !== ReferralCreditUsage::STATUS_PENDING) {
            return;
        }

        $credit = ReferralCredit::lockForUpdate()->find($usage->credit_id);

        if ($credit) {
            $credit->remaining += $usage->amount;
            $credit->status = ReferralCredit::STATUS_AVAILABLE;
            $credit->save();
        }

        $usage->update(['status' => ReferralCreditUsage::STATUS_RELEASED]);
    }
}

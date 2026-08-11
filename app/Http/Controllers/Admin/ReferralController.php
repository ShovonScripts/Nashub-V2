<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referral;
use App\Models\ReferralCredit;
use App\Models\ReferralCreditUsage;
use App\Models\User;
use App\Services\ReferralCreditService;
use App\Services\ReferralService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReferralController extends Controller
{
    public function __construct(
        protected ReferralService $referralService,
        protected ReferralCreditService $creditService,
    ) {}

    public function index(Request $request)
    {
        $query = Referral::query()
            ->with('referrerUser', 'referredUser')
            ->withCount('credits');

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->boolean('fraud')) {
            $query->where('is_fraud', true);
        }

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($w) use ($q) {
                $w->where('referral_code', 'like', "%{$q}%")
                    ->orWhereHas('referrerUser', fn ($u) => $u->where('email', 'like', "%{$q}%"))
                    ->orWhereHas('referredUser', fn ($u) => $u->where('email', 'like', "%{$q}%"));
            });
        }

        $referrals = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $counts = [
            'total' => Referral::count(),
            'pending_verification' => Referral::where('status', Referral::STATUS_PENDING_VERIFICATION)->count(),
            'rewarded_pending_hold' => Referral::where('status', Referral::STATUS_REWARDED_PENDING_HOLD)->count(),
            'rewarded' => Referral::where('status', Referral::STATUS_REWARDED)->count(),
            'cancelled' => Referral::where('status', Referral::STATUS_CANCELLED)->count(),
            'expired' => Referral::where('status', Referral::STATUS_EXPIRED)->count(),
            'fraud' => Referral::where('is_fraud', true)->count(),
        ];

        $statuses = [
            Referral::STATUS_PENDING_VERIFICATION,
            Referral::STATUS_REWARDED_PENDING_HOLD,
            Referral::STATUS_REWARDED,
            Referral::STATUS_EXPIRED,
            Referral::STATUS_CANCELLED,
        ];

        return view('admin.referrals.index', compact('referrals', 'counts', 'statuses'));
    }

    public function show($id)
    {
        $referral = Referral::with('referrerUser', 'referredUser', 'credits.usages.payment')
            ->findOrFail($id);

        $availableBalance = $referral->referrerUser
            ? $this->creditService->availableBalance($referral->referrerUser)
            : 0;

        $statuses = [
            Referral::STATUS_PENDING_VERIFICATION,
            Referral::STATUS_REWARDED_PENDING_HOLD,
            Referral::STATUS_REWARDED,
            Referral::STATUS_EXPIRED,
            Referral::STATUS_CANCELLED,
        ];

        return view('admin.referrals.show', compact('referral', 'availableBalance', 'statuses'));
    }

    public function void(Request $request, $id)
    {
        $data = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $referral = Referral::findOrFail($id);

        if (in_array($referral->status, [Referral::STATUS_REWARDED, Referral::STATUS_EXPIRED, Referral::STATUS_CANCELLED], true)) {
            return back()->with('error', 'This referral is already in a final state and cannot be voided.');
        }

        $this->referralService->adminVoid($referral, $data['reason'] ?? null);

        return back()->with('success', 'Referral voided. Any available credit from it was expired.');
    }

    public function flagFraud(Request $request, $id)
    {
        $data = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $referral = Referral::findOrFail($id);

        if (in_array($referral->status, [Referral::STATUS_REWARDED, Referral::STATUS_EXPIRED, Referral::STATUS_CANCELLED], true)) {
            return back()->with('error', 'Only non-final referrals can be flagged for fraud. Use void for final referrals.');
        }

        $this->referralService->adminFlagFraud($referral, $data['reason'] ?? null);

        return back()->with('success', 'Referral flagged as fraud.');
    }

    public function clearFraud($id)
    {
        $referral = Referral::findOrFail($id);
        $this->referralService->adminClearFraud($referral);

        return back()->with('success', 'Fraud flag removed.');
    }

    public function adjustCredit(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'delta' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:500',
        ]);

        $deltaPence = (int) round((float) $data['delta'] * 100);
        $delta = $request->has('remove') ? -1 * $deltaPence : $deltaPence;
        $user = User::findOrFail($data['user_id']);

        try {
            $this->creditService->adminAdjustBalance($user, $delta, $data['reason']);
        } catch (\RuntimeException $e) {
            Log::warning('Referral credit adjustment failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);

            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', sprintf(
            'Credit balance adjusted by %s for %s.',
            '£' . number_format($deltaPence / 100, 2),
            $user->email
        ));
    }
}

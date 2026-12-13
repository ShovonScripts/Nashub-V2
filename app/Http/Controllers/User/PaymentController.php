<?php

namespace App\Http\Controllers\User;

use App\Actions\Payment\AdditionalUpdateCheckoutAction;
use App\Actions\Payment\AddonPurchaseCheckoutAction;
use App\Actions\Payment\MaintenanceCheckoutAction;
use App\Actions\Payment\SetupFeeCheckoutAction;
use App\Events\PaymentCompleted;
use App\Http\Controllers\Controller;
use App\Models\AddonUser;
use App\Models\Application;
use App\Models\Payment;
use App\Models\ReferralCreditUsage;
use App\Models\Setting;
use App\Services\EmailNotificationService;
use App\Services\ReferralCreditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Coupon as StripeCoupon;
use Stripe\Stripe as Stripe;

class PaymentController extends Controller
{
    public function __construct(
        protected EmailNotificationService $emailService,
        protected SetupFeeCheckoutAction $setupFeeAction,
        protected MaintenanceCheckoutAction $maintenanceAction,
        protected AddonPurchaseCheckoutAction $addonPurchaseAction,
        protected AdditionalUpdateCheckoutAction $additionalUpdateAction,
        protected ReferralCreditService $referralCreditService,
    ) {}

    public function index(Request $request)
    {
        $user = auth()->user();
        $subscription = $user->subscription('default');

        $typeFilter = $request->get('type');
        $statusFilter = $request->get('status');

        $paymentsQuery = $user->payments()->latest();

        if ($typeFilter && in_array($typeFilter, Payment::$types)) {
            $paymentsQuery->where('type', $typeFilter);
        }

        if ($statusFilter && in_array($statusFilter, Payment::$statuses)) {
            $paymentsQuery->where('status', $statusFilter);
        }

        $payments = $paymentsQuery->paginate(15);

        $totalPayments = $user->payments()->count();
        $totalSpent = $user->payments()->where('status', Payment::STATUS_COMPLETED)->sum('amount');
        $lastPayment = $user->payments()->where('status', Payment::STATUS_COMPLETED)->latest()->first();

        $portalUrl = $user->stripe_id ? $user->billingPortalUrl(route('user.payments.index')) : null;

        $profile = $user->profile;
        $nextPayment = null;
        $nextPaymentAmount = null;
        $daysLeft = null;

        if ($profile && $profile->domain_type) {
            $planPricing = pricing($profile->domain_type);

            if ($profile->domain_type === 'custom_domain' && $subscription && $subscription->active()) {
                $stripeSub = $subscription->asStripeSubscription();
                if (isset($stripeSub->current_period_end)) {
                    $nextPayment = Carbon::createFromTimestamp($stripeSub->current_period_end);
                }
                $nextPaymentAmount = $planPricing['maintenance_fee'];
            } else {
                $lastMaintPayment = $user->payments()
                    ->where('status', Payment::STATUS_COMPLETED)
                    ->whereIn('type', [Payment::TYPE_SETUP_FEE, Payment::TYPE_MAINTENANCE])
                    ->latest()
                    ->first();

                if ($lastMaintPayment) {
                    $period = $planPricing['maintenance_period'] ?? 'year';
                    $nextPayment = $lastMaintPayment->created_at->add($period === 'month' ? 'month' : 'year', 1);
                    $nextPaymentAmount = $planPricing['maintenance_fee'];
                }
            }

            if ($nextPayment) {
                $daysLeft = (int) now()->startOfDay()->diffInDays($nextPayment->copy()->startOfDay(), false);
            }
        }

        $subscriptionLabel = null;
        if ($subscription && $subscription->active()) {
            $subPlan = $profile?->domain_type ?? 'subdomain';
            $subPricing = pricing($subPlan);
            $subAmount = $subPricing['maintenance_fee'] ?? 0;
            $subPeriod = $subPricing['maintenance_period'] ?? 'year';
            $label = ucfirst(str_replace('_', ' ', $subPlan));
            $formattedAmount = '£' . number_format($subAmount / 100, 2);
            $subscriptionLabel = "{$label} — {$formattedAmount}/{$subPeriod}";
        }

        $pricing = pricing();

        return view('user.payments.index', compact(
            'payments', 'subscription', 'totalPayments', 'totalSpent', 'lastPayment', 'portalUrl',
            'typeFilter', 'statusFilter', 'profile', 'nextPayment', 'nextPaymentAmount', 'daysLeft',
            'pricing', 'subscriptionLabel'
        ));
    }

    public function checkout(Request $request)
    {
        $type = $request->get('type', Payment::TYPE_SETUP_FEE);
        $plan = $request->get('plan', 'subdomain');
        $maintenanceType = $request->get('maintenance_type', 'monthly');
        $updateRequestId = $request->get('update_request_id');
        $addonIds = $request->input('addon_ids', []);
        $couponCode = $request->get('coupon_code');
        $user = auth()->user();

        $pricing = pricing($plan);
        if (!$pricing) {
            $pricing = pricing('subdomain');
            $plan = 'subdomain';
        }

        $referralUsages = [];

        try {
            $result = match ($type) {
                Payment::TYPE_SETUP_FEE => $this->setupFeeAction->execute($user, $plan, $addonIds, $couponCode),
                Payment::TYPE_MAINTENANCE => $this->maintenanceAction->execute($user, $plan, $maintenanceType, $couponCode),
                Payment::TYPE_ADDON_PURCHASE => $this->addonPurchaseAction->execute($user, $addonIds, $couponCode),
                Payment::TYPE_ADDITIONAL_UPDATE => $this->additionalUpdateAction->execute($user, $plan, $updateRequestId, $couponCode),
                default => throw new \Exception("Unknown payment type: {$type}"),
            };

            if (!$result->success) {
                if ($result->redirectRoute) {
                    return redirect()->route($result->redirectRoute)
                        ->withErrors(['error' => $result->error]);
                }
                return back()->withErrors(['error' => $result->error]);
            }

            $referralUsages = $this->referralCreditService->applyToCheckout($user, $result);

            if ($result->hasZeroAmount()) {
                return $this->handleZeroAmountPayment($user, $result, $referralUsages);
            }

            $session = null;
            if (!empty($result->items)) {
                $session = $this->handlePaidItems($user, $result, $referralUsages);
            }

            if (!empty($result->freeAddons)) {
                $this->handleFreeAddons($user, $result->freeAddons);
            }

            if ($session) {
                return redirect($session->url);
            }

            return redirect()->route('user.payments.index')
                ->with('success', 'Free add-ons have been added to your account.');
        } catch (\Exception $e) {
            $this->referralCreditService->release($referralUsages);
            return back()->withErrors(['error' => 'Payment failed: ' . $e->getMessage()]);
        }
    }

    protected function handleZeroAmountPayment($user, $result, array $referralUsages = [])
    {
        $createdPayments = [];

        foreach ($result->paymentsData as $data) {
            $payment = Payment::create(array_merge($data, [
                'user_id' => $user->id,
                'invoice_number' => Payment::generateInvoiceNumber(),
                'amount' => $data['final_amount'] ?? 0,
                'status' => Payment::STATUS_COMPLETED,
                'paid_at' => now(),
            ]));

            if (isset($data['_addon_id'])) {
                AddonUser::create([
                    'user_id' => $user->id,
                    'addon_id' => $data['_addon_id'],
                    'payment_id' => $payment->id,
                    'price_paid' => $data['final_amount'] ?? 0,
                    'purchased_at' => now(),
                ]);
            }

            $createdPayments[] = $payment;
        }

        if (!empty($createdPayments) && !empty($referralUsages)) {
            $this->referralCreditService->attachToPayment($referralUsages, $createdPayments[0]);
        }

        if (!empty($result->freeAddons)) {
            $this->handleFreeAddons($user, $result->freeAddons);
        }

        if (!empty($createdPayments)) {
            event(new PaymentCompleted($createdPayments[0]));
        }

        $type = $result->metadata['type'] ?? null;

        if ($type === Payment::TYPE_SETUP_FEE) {
            $user = auth()->user();
            $hasApplication = $user->applications()
                ->whereIn('status', Application::$activeStatuses)
                ->exists();

            if (!$hasApplication) {
                return redirect()->route('user.applications.create')
                    ->with('success', 'Coupon applied! Your payment is complete. Now submit your application so we can start building your portfolio.');
            }
        }

        return redirect()->route('user.payments.index')
            ->with('success', 'Coupon applied! Your payment has been completed successfully.');
    }

    protected function handlePaidItems($user, $result, array $referralUsages = [])
    {
        Stripe::setApiKey(config('cashier.secret'));

        $sessionOptions = [
            'success_url' => route('user.payments.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('user.payments.cancel'),
            'metadata' => $result->metadata,
        ];

        if ($result->discountAmount > 0 && $result->originalAmount > 0) {
            $percentOff = (int) round($result->discountAmount / $result->originalAmount * 100);
            if ($percentOff > 0) {
                $stripeCoupon = StripeCoupon::create([
                    'percent_off' => $percentOff,
                    'duration' => 'once',
                    'max_redemptions' => 1,
                ]);
                $sessionOptions['discounts'] = [['coupon' => $stripeCoupon->id]];
            }
        }

        $session = $user->checkout($result->items, $sessionOptions);

        $sessionId = $session->id;

        $addonIdsInData = collect($result->paymentsData)->pluck('_addon_id')->filter()->values();
        if ($addonIdsInData->isNotEmpty()) {
            AddonUser::where('user_id', $user->id)
                ->whereIn('addon_id', $addonIdsInData)
                ->whereNull('purchased_at')
                ->delete();
        }

        $createdPayments = [];

        foreach ($result->paymentsData as $data) {
            $paymentData = array_merge($data, [
                'user_id' => $user->id,
                'stripe_payment_intent_id' => $sessionId,
                'status' => Payment::STATUS_PENDING,
                'amount' => $data['final_amount'] ?? $data['amount'],
            ]);

            unset($paymentData['_addon_id']);

            $payment = Payment::create($paymentData);
            $createdPayments[] = $payment;

            if (isset($data['_addon_id'])) {
                AddonUser::create([
                    'user_id' => $user->id,
                    'addon_id' => $data['_addon_id'],
                    'payment_id' => $payment->id,
                    'price_paid' => $data['final_amount'] ?? $data['amount'],
                ]);
            }
        }

        if (!empty($createdPayments) && !empty($referralUsages)) {
            $this->referralCreditService->attachToPayment($referralUsages, $createdPayments[0]);
        }

        return $session;
    }

    protected function handleFreeAddons($user, array $freeAddons): void
    {
        foreach ($freeAddons as $freeAddon) {
            $payment = Payment::create([
                'user_id' => $user->id,
                'amount' => 0,
                'type' => Payment::TYPE_ADDON_PURCHASE,
                'plan_type' => 'addon',
                'status' => Payment::STATUS_COMPLETED,
                'paid_at' => now(),
            ]);

            AddonUser::create([
                'user_id' => $user->id,
                'addon_id' => $freeAddon->id,
                'payment_id' => $payment->id,
                'price_paid' => 0,
                'purchased_at' => now(),
            ]);
        }
    }

    public function success(Request $request)
    {
        Stripe::setApiKey(config('cashier.secret'));

        $sessionId = $request->get('session_id');

        if ($sessionId) {
            $payments = Payment::where('stripe_payment_intent_id', $sessionId)->get();

            if ($payments->isEmpty()) {
                Log::warning('No payments found for session', ['session_id' => $sessionId]);
                return redirect()->route('user.payments.index')
                    ->with('success', 'Payment completed successfully.');
            }

            $alreadyCompleted = $payments->contains(fn($p) => $p->status === Payment::STATUS_COMPLETED);

            if ($alreadyCompleted) {
                return redirect()->route('user.payments.index')
                    ->with('success', 'Payment completed successfully.');
            }

            try {
                $session = StripeSession::retrieve($sessionId);
                if ($session->payment_status === 'paid') {
                    foreach ($payments as $payment) {
                        $payment->update([
                            'invoice_number' => $payment->invoice_number ?? Payment::generateInvoiceNumber(),
                            'status' => Payment::STATUS_COMPLETED,
                            'paid_at' => now(),
                        ]);
                        event(new PaymentCompleted($payment));
                    }
                } else {
                    Log::warning('Stripe session not yet paid, will retry on next page load', [
                        'session_id' => $sessionId,
                        'payment_status' => $session->payment_status,
                    ]);
                    return redirect()->route('user.payments.checkout', [
                        'type' => $payments->first()->type,
                        'plan' => $payments->first()->plan_type ?? 'subdomain',
                    ])->with('warning', 'Payment is being processed. Please wait a moment and try again.');
                }
            } catch (\Exception $e) {
                Log::error('Failed to verify Stripe session: ' . $e->getMessage(), [
                    'session_id' => $sessionId,
                ]);
                return redirect()->route('user.payments.index')
                    ->with('warning', 'Payment received! Your payment status will update shortly.');
            }

            $completed = $payments->firstWhere('status', Payment::STATUS_COMPLETED);

            if ($completed && $completed->type === Payment::TYPE_SETUP_FEE) {
                $user = auth()->user();
                $hasApplication = $user->applications()
                    ->whereIn('status', Application::$activeStatuses)
                    ->exists();

                if (!$hasApplication) {
                    return redirect()->route('user.applications.create')
                        ->with('success', 'Payment received! Now submit your application so we can start building your portfolio.');
                }
            }
        }

        return redirect()->route('user.payments.index')
            ->with('success', 'Payment completed successfully.');
    }

    public function cancel()
    {
        $user = auth()->user();

        $pendingPayments = Payment::where('user_id', $user->id)
            ->where('status', Payment::STATUS_PENDING)
            ->whereIn('type', Payment::$types)
            ->get();

        foreach ($pendingPayments as $payment) {
            $pendingUsages = ReferralCreditUsage::where('payment_id', $payment->id)
                ->where('status', ReferralCreditUsage::STATUS_PENDING)
                ->get()
                ->all();
            $this->referralCreditService->release($pendingUsages);

            AddonUser::where('payment_id', $payment->id)->delete();
            $payment->delete();
        }

        return redirect()->route('user.payments.index')
            ->with('error', 'Payment was cancelled.');
    }

    public function createSubscription(Request $request)
    {
        $user = auth()->user();

        if ($user->subscribed('default')) {
            return back()->with('error', 'You already have an active subscription.');
        }

        $profile = $user->profile;
        $planType = $profile ? $profile->domain_type : 'subdomain';
        $currency = Setting::get('currency', config('nashub.currency'));

        $priceId = $planType === 'custom_domain'
            ? config('cashier.named_prices.' . $currency . '_custom_domain_maintenance_fee')
            : config('cashier.named_prices.' . $currency . '_subdomain_maintenance_fee');

        if (!$priceId) {
            return back()->with('error', 'Subscription price not configured.');
        }

        return $user->newSubscription('default', $priceId)
            ->create($request->paymentMethod);
    }

    public function cancelSubscription(Request $request)
    {
        $user = auth()->user();

        if ($user->subscription('default')) {
            $user->subscription('default')->cancel();
        }

        return back()->with('success', 'Subscription cancelled. You will have access until the end of your billing period.');
    }

    public function resumeSubscription()
    {
        $user = auth()->user();

        if ($user->subscription('default') && $user->subscription('default')->onGracePeriod()) {
            $user->subscription('default')->resume();
        }

        return back()->with('success', 'Subscription resumed.');
    }

    public function downloadInvoice($id)
    {
        $payment = Payment::where('user_id', auth()->id())
            ->where('status', Payment::STATUS_COMPLETED)
            ->findOrFail($id);

        $user = auth()->user();
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        $pdf = Pdf::loadView('user.payments.invoice-pdf', compact('payment', 'user', 'settings'));

        $filename = 'invoice-' . ($payment->invoice_number ?? $payment->id) . '.pdf';
        return $pdf->download($filename);
    }
}

<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\AddonUser;
use App\Models\Payment;
use App\Models\Profile;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function choose(): View
    {
        $user = auth()->user();
        $profile = $user->profile;
        $subscription = $user->subscription('default');

        $subPricing = pricing('subdomain');
        $customPricing = pricing('custom_domain');

        $fp = fn($pence, $decimals = 2) => number_format($pence / 100, $decimals);

        $formatted = [
            'sub_setup' => $fp($subPricing['setup_fee'], 0),
            'sub_maint' => $fp($subPricing['maintenance_fee'], 0),
            'custom_setup' => $fp($customPricing['setup_fee'], 0),
            'custom_maint_monthly' => $fp($customPricing['maintenance_fee'], 0),
            'custom_maint_yearly' => $fp($customPricing['maintenance_fee_yearly'], 0),
            'custom_maint_yearly_normal' => $fp($customPricing['maintenance_fee_yearly_normal'], 0),
            'custom_yearly_save' => $fp($customPricing['maintenance_fee_yearly_normal'] - $customPricing['maintenance_fee_yearly'], 0),
            'sub_per_month' => $fp($subPricing['per_month_equivalent'], 0),
            'sub_setup_pence' => $subPricing['setup_fee'],
            'custom_setup_pence' => $customPricing['setup_fee'],
        ];

        $currentPlan = null;
        $nextPayment = null;
        $nextPaymentAmount = null;

        if ($profile && $profile->domain_type) {
            $planPricing = pricing($profile->domain_type) ?? null;
            $currentPlan = [
                'type' => $profile->domain_type,
                'pricing' => $planPricing,
                'url' => $profile->portfolio_url,
                'domain' => $profile->slug ?? $profile->custom_domain ?? null,
            ];

            if ($planPricing && $subscription && $subscription->active()) {
                $stripeSub = $subscription->asStripeSubscription();
                if (isset($stripeSub->current_period_end)) {
                    $nextPayment = Carbon::createFromTimestamp($stripeSub->current_period_end);
                }
                $nextPaymentAmount = $planPricing['maintenance_fee'];
            } elseif ($planPricing) {
                $lastPayment = $user->payments()
                    ->where('status', 'completed')
                    ->whereIn('type', [Payment::TYPE_SETUP_FEE, Payment::TYPE_MAINTENANCE])
                    ->latest()
                    ->first();

                if ($lastPayment) {
                    $period = $planPricing['maintenance_period'] ?? 'year';
                    $nextPayment = $lastPayment->created_at->add($period === 'month' ? 'month' : 'year', 1);
                    $nextPaymentAmount = $planPricing['maintenance_fee'];
                }
            }
        }

        $availableAddons = Addon::active()->visibleOnCheckout()->sortable()->get();
        $ownedAddonIds = AddonUser::where('user_id', $user->id)
            ->whereNotNull('purchased_at')
            ->pluck('addon_id')
            ->toArray();

        $addonPrices = $availableAddons->mapWithKeys(fn($a) => [$a->id => $a->effective_price]);

        $yearlyPriceConfigured = (bool) config('cashier.named_prices.gbp_custom_domain_maintenance_fee_yearly');

        return view('user.packages.choose', compact(
            'profile', 'subscription', 'formatted', 'currentPlan',
            'nextPayment', 'nextPaymentAmount', 'availableAddons',
            'ownedAddonIds', 'addonPrices', 'yearlyPriceConfigured'
        ));
    }

    public function checkSlug(Request $request): JsonResponse
    {
        $request->validate(['slug' => 'required|string|max:255|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/']);

        $slug = strtolower($request->slug);
        $profile = auth()->user()->profile;

        $query = Profile::where('slug', $slug);
        if ($profile) {
            $query->where('id', '!=', $profile->id);
        }

        $taken = $query->exists();

        return response()->json([
            'available' => !$taken,
            'slug' => $slug,
            'url' => "https://{$slug}.nashub.uk",
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $profile = $user->profile;

        $alreadyPaid = $user->payments()
            ->where('type', Payment::TYPE_SETUP_FEE)
            ->where('status', Payment::STATUS_COMPLETED)
            ->exists();

        if ($alreadyPaid) {
            return redirect()->route('user.packages.choose')
                ->with('error', 'You have already purchased a plan. If you need to make changes, please contact support.');
        }

        $validated = $request->validate([
            'domain_type' => 'required|in:subdomain,custom_domain',
            'slug' => 'required_if:domain_type,subdomain|nullable|string|max:255|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/' . ($profile ? '|unique:profiles,slug,' . $profile->id : '|unique:profiles,slug'),
            'custom_domain' => 'required_if:domain_type,custom_domain|nullable|string|max:255',
            'addon_ids' => 'nullable|array',
            'addon_ids.*' => 'exists:addons,id',
            'maintenance_preference' => 'nullable|in:monthly,yearly',
        ]);

        if ($validated['domain_type'] === 'subdomain') {
            $validated['slug'] = strtolower($validated['slug']);
            $validated['domain_type'] = 'subdomain';
            $validated['portfolio_url'] = 'https://' . $validated['slug'] . '.nashub.uk';
        } else {
            $validated['domain_type'] = 'custom_domain';
            $validated['custom_domain'] = strtolower($validated['custom_domain']);
            $validated['portfolio_url'] = 'https://' . $validated['custom_domain'];
            unset($validated['slug']);
        }

        if ($profile) {
            $profile->update($validated);
        } else {
            $validated['user_id'] = auth()->id();
            $validated['status'] = 'draft';
            $validated['full_name'] = '';
            $profile = Profile::create($validated);
        }

        $redirectParams = [
            'type' => 'setup_fee',
            'plan' => $validated['domain_type'],
            'maintenance_type' => $validated['maintenance_preference'] ?? 'monthly',
        ];

        $addonIds = $request->input('addon_ids', []);
        if (!empty($addonIds)) {
            $redirectParams['addon_ids'] = $addonIds;
        }

        if ($request->filled('coupon_code')) {
            $redirectParams['coupon_code'] = $request->input('coupon_code');
        }

        return redirect()->route('user.payments.checkout', $redirectParams)
            ->with('success', 'Domain selected! Complete payment to activate your portfolio.');
    }
}

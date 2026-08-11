<?php

namespace Tests\Feature;

use App\Actions\Payment\CheckoutResult;
use App\Events\PaymentCompleted;
use App\Models\Payment;
use App\Models\Referral;
use App\Models\ReferralCredit;
use App\Models\ReferralCreditUsage;
use App\Models\Setting;
use App\Models\User;
use App\Services\ReferralCreditService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Stripe\ApiRequestor;
use Tests\TestCase;

class ReferralCreditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('referral_enabled', '1');
        Setting::set('referral_max_per_month', '5');
        Setting::set('referral_hold_days', '7');
        Setting::set('referral_guard_self_referral', '1');
        Setting::set('referral_guard_monthly_cap', '1');
    }

    private function service(): ReferralCreditService
    {
        return app(ReferralCreditService::class);
    }

    private function creditFor(User $user, int $amount): ReferralCredit
    {
        return ReferralCredit::create([
            'user_id' => $user->id,
            'referral_id' => Referral::create([
                'referrer_user_id' => $user->id,
                'referred_user_id' => User::factory()->create()->id,
                'referral_code' => 'CODE' . random_int(100, 999),
                'status' => Referral::STATUS_REWARDED,
            ])->id,
            'amount' => $amount,
            'remaining' => $amount,
            'status' => ReferralCredit::STATUS_AVAILABLE,
        ]);
    }

    public function test_apply_to_checkout_folds_available_credit(): void
    {
        $user = User::factory()->create();
        $this->creditFor($user, 300);

        $result = new CheckoutResult(
            items: ['price_test' => 1],
            paymentsData: [['amount' => 1000, 'type' => Payment::TYPE_SETUP_FEE, 'plan_type' => 'subdomain']],
            originalAmount: 1000,
            finalAmount: 1000,
        );

        $usages = $this->service()->applyToCheckout($user, $result);

        $this->assertSame(300, $result->discountAmount);
        $this->assertSame(700, $result->finalAmount);
        $this->assertSame(700, $result->paymentsData[0]['final_amount']);
        $this->assertCount(1, $usages);
        $this->assertDatabaseHas('referral_credit_usages', [
            'amount' => 300,
            'type' => ReferralCreditUsage::TYPE_CHECKOUT,
            'status' => ReferralCreditUsage::STATUS_PENDING,
        ]);
        $this->assertSame(0, ReferralCredit::find($usages[0]->credit_id)->remaining);
    }

    public function test_apply_to_checkout_does_not_exceed_balance_or_amount(): void
    {
        $user = User::factory()->create();
        $this->creditFor($user, 300);

        $result = new CheckoutResult(
            items: ['price_test' => 1],
            paymentsData: [['amount' => 200, 'type' => Payment::TYPE_MAINTENANCE, 'plan_type' => 'subdomain']],
            originalAmount: 200,
            finalAmount: 200,
        );

        $usages = $this->service()->applyToCheckout($user, $result);

        $this->assertSame(200, $result->discountAmount);
        $this->assertSame(0, $result->finalAmount);
        $this->assertCount(1, $usages);
        $this->assertSame(100, ReferralCredit::find($usages[0]->credit_id)->remaining);
    }

    public function test_apply_to_checkout_is_noop_when_disabled_or_no_balance(): void
    {
        $user = User::factory()->create();

        $result = new CheckoutResult(
            items: ['price_test' => 1],
            paymentsData: [['amount' => 1000, 'type' => Payment::TYPE_SETUP_FEE, 'plan_type' => 'subdomain']],
            originalAmount: 1000,
            finalAmount: 1000,
        );

        $this->assertSame([], $this->service()->applyToCheckout($user, $result));
        $this->assertSame(1000, $result->finalAmount);

        Setting::set('referral_enabled', '0');

        $this->creditFor($user, 300);

        $this->assertSame([], $this->service()->applyToCheckout($user, $result));
        $this->assertSame(1000, $result->finalAmount);
    }

    public function test_payment_completed_marks_pending_usage_used(): void
    {
        $user = User::factory()->create();
        $credit = $this->creditFor($user, 300);

        $usage = ReferralCreditUsage::create([
            'credit_id' => $credit->id,
            'amount' => 300,
            'type' => ReferralCreditUsage::TYPE_CHECKOUT,
            'status' => ReferralCreditUsage::STATUS_PENDING,
        ]);

        $payment = Payment::create([
            'user_id' => $user->id,
            'amount' => 0,
            'type' => Payment::TYPE_SETUP_FEE,
            'plan_type' => 'subdomain',
            'status' => Payment::STATUS_COMPLETED,
        ]);

        $this->service()->attachToPayment([$usage], $payment);

        event(new PaymentCompleted($payment));

        $this->assertSame(ReferralCreditUsage::STATUS_USED, $usage->refresh()->status);
    }

    public function test_deleting_pending_payment_releases_usage(): void
    {
        $user = User::factory()->create();
        $this->creditFor($user, 300);

        $usages = $this->service()->reserve($user, 300, ReferralCreditUsage::TYPE_CHECKOUT);
        $usage = $usages[0];
        $credit = $usage->credit;

        $this->assertSame(0, $credit->remaining);

        $payment = Payment::create([
            'user_id' => $user->id,
            'amount' => 300,
            'type' => Payment::TYPE_SETUP_FEE,
            'plan_type' => 'subdomain',
            'status' => Payment::STATUS_PENDING,
        ]);

        $this->service()->attachToPayment([$usage], $payment);

        $payment->delete();

        $this->assertSame(ReferralCreditUsage::STATUS_RELEASED, $usage->refresh()->status);
        $this->assertSame(300, $credit->refresh()->remaining);
        $this->assertSame(ReferralCredit::STATUS_AVAILABLE, $credit->refresh()->status);
    }

    public function test_deleting_completed_payment_does_not_release_usage(): void
    {
        $user = User::factory()->create();
        $credit = $this->creditFor($user, 300);

        $usage = ReferralCreditUsage::create([
            'credit_id' => $credit->id,
            'amount' => 300,
            'type' => ReferralCreditUsage::TYPE_CHECKOUT,
            'status' => ReferralCreditUsage::STATUS_USED,
        ]);

        $payment = Payment::create([
            'user_id' => $user->id,
            'amount' => 0,
            'type' => Payment::TYPE_SETUP_FEE,
            'plan_type' => 'subdomain',
            'status' => Payment::STATUS_COMPLETED,
        ]);

        $this->service()->attachToPayment([$usage], $payment);

        $payment->delete();

        $this->assertSame(ReferralCreditUsage::STATUS_USED, $usage->refresh()->status);
        $this->assertSame(300, $credit->refresh()->remaining);
    }

    public function test_zero_amount_checkout_path_uses_credit_end_to_end(): void
    {
        config(['cashier.named_prices.gbp_custom_domain_setup_fee' => 'price_test']);

        $user = User::factory()->create();
        $this->creditFor($user, 1500);

        $response = $this->actingAs($user)
            ->get(route('user.payments.checkout', ['type' => Payment::TYPE_SETUP_FEE, 'plan' => 'custom_domain']));

        $response->assertStatus(302);

        $this->assertDatabaseHas('payments', [
            'user_id' => $user->id,
            'type' => Payment::TYPE_SETUP_FEE,
            'status' => Payment::STATUS_COMPLETED,
            'amount' => 0,
        ]);

        $this->assertDatabaseHas('referral_credit_usages', [
            'amount' => 1200,
            'type' => ReferralCreditUsage::TYPE_CHECKOUT,
            'status' => ReferralCreditUsage::STATUS_USED,
        ]);

        $this->assertSame(300, ReferralCredit::where('user_id', $user->id)->first()->remaining);
    }

    public function test_invoice_created_webhook_applies_credit(): void
    {
        ApiRequestor::setHttpClient(new FakeStripeClient);

        $user = User::factory()->create(['stripe_id' => 'cus_test_1']);
        $this->creditFor($user, 1500);

        $payload = [
            'id' => 'evt_invoice_created',
            'type' => 'invoice.created',
            'data' => [
                'object' => [
                    'id' => 'in_test_1',
                    'customer' => 'cus_test_1',
                    'subscription' => 'sub_test_1',
                    'currency' => 'gbp',
                    'amount_due' => 500,
                    'amount_remaining' => 500,
                ],
            ],
        ];

        $response = $this->postSignedWebhook($payload);

        $response->assertOk();

        $this->assertDatabaseHas('referral_credit_usages', [
            'type' => ReferralCreditUsage::TYPE_INVOICE,
            'amount' => 500,
            'status' => ReferralCreditUsage::STATUS_PENDING,
        ]);

        $this->assertSame(1000, ReferralCredit::where('user_id', $user->id)->first()->remaining);
    }

    public function test_invoice_created_webhook_ignores_checkout_invoices(): void
    {
        ApiRequestor::setHttpClient(new FakeStripeClient);

        $user = User::factory()->create(['stripe_id' => 'cus_test_1']);
        $this->creditFor($user, 1500);

        $payload = [
            'id' => 'evt_invoice_created_checkout',
            'type' => 'invoice.created',
            'data' => [
                'object' => [
                    'id' => 'in_test_2',
                    'customer' => 'cus_test_1',
                    'subscription' => null,
                    'currency' => 'gbp',
                    'amount_due' => 1000,
                ],
            ],
        ];

        $response = $this->postSignedWebhook($payload);

        $response->assertOk();

        $this->assertDatabaseMissing('referral_credit_usages', [
            'type' => ReferralCreditUsage::TYPE_INVOICE,
        ]);

        $this->assertSame(1500, ReferralCredit::where('user_id', $user->id)->first()->remaining);
    }

    public function test_invoice_paid_webhook_finalizes_invoice_usage(): void
    {
        $user = User::factory()->create(['stripe_id' => 'cus_test_1']);
        $credit = $this->creditFor($user, 1500);

        ReferralCreditUsage::create([
            'credit_id' => $credit->id,
            'amount' => 500,
            'type' => ReferralCreditUsage::TYPE_INVOICE,
            'status' => ReferralCreditUsage::STATUS_PENDING,
        ]);

        $payload = [
            'id' => 'evt_invoice_paid',
            'type' => 'invoice.paid',
            'data' => [
                'object' => [
                    'id' => 'in_test_1',
                    'customer' => 'cus_test_1',
                    'subscription' => 'sub_test_1',
                    'payment_intent' => 'pi_test_1',
                    'amount_paid' => 500,
                ],
            ],
        ];

        $response = $this->postSignedWebhook($payload);

        $response->assertOk();

        $this->assertDatabaseHas('payments', [
            'user_id' => $user->id,
            'type' => Payment::TYPE_MAINTENANCE,
            'status' => Payment::STATUS_COMPLETED,
        ]);

        $this->assertDatabaseHas('referral_credit_usages', [
            'type' => ReferralCreditUsage::TYPE_INVOICE,
            'status' => ReferralCreditUsage::STATUS_USED,
        ]);
    }

    private function postSignedWebhook(array $payload)
    {
        $secret = 'whsec_test_secret';
        Setting::set('stripe_webhook_secret', $secret);

        $json = json_encode($payload);
        $timestamp = time();
        $signature = hash_hmac('sha256', $timestamp . '.' . $json, $secret);

        return $this->postJson('/stripe/webhook', json_decode($json, true), [
            'Stripe-Signature' => "t={$timestamp},v1={$signature}",
        ]);
    }
}

class FakeStripeClient implements \Stripe\HttpClient\ClientInterface
{
    public function request($method, $absUrl, $headers, $params, $hasFile, $apiMode = 'v1', $maxNetworkRetries = null)
    {
        $object = str_contains($absUrl, '/coupons') ? 'coupon' : 'invoice';

        $rbody = json_encode([
            'id' => 'stripe_obj_' . substr(md5($absUrl), 0, 8),
            'object' => $object,
        ]);

        return [$rbody, 200, []];
    }
}

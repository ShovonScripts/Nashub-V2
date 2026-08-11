<?php

namespace Tests\Feature;

use App\Models\AdminAudit;
use App\Models\Referral;
use App\Models\ReferralCredit;
use App\Models\Setting;
use App\Models\User;
use App\Services\ReferralCreditService;
use App\Services\ReferralService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReferralTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $referrer;
    private User $referred;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('site_name', 'NasHub');
        Setting::set('stripe_key', 'pk_test_xxx');
        Setting::set('stripe_secret', 'sk_test_xxx');
        Setting::set('stripe_price_id_monthly', 'price_test_monthly');

        $this->admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->referrer = User::factory()->create([
            'email' => 'referrer@test.com',
            'email_verified_at' => now(),
        ]);

        $this->referred = User::factory()->create([
            'email' => 'referred@test.com',
            'email_verified_at' => now(),
        ]);
    }

    private function referral(string $status = Referral::STATUS_PENDING_VERIFICATION, array $overrides = []): Referral
    {
        return Referral::create(array_merge([
            'referrer_user_id' => $this->referrer->id,
            'referred_user_id' => $this->referred->id,
            'referral_code' => 'ABC123',
            'status' => $status,
            'reward_amount' => 300,
        ], $overrides));
    }

    private function availableBalance(User $user): int
    {
        return app(ReferralCreditService::class)->availableBalance($user);
    }

    public function test_admin_can_view_referrals_index(): void
    {
        $this->referral(Referral::STATUS_REWARDED, ['reward_amount' => 300]);

        $response = $this->actingAs($this->admin)->get(route('admin.referrals.index'));

        $response->assertOk();
        $response->assertSee($this->referrer->email);
        $response->assertSee($this->referred->email);
        $response->assertSee('ABC123');
        $response->assertSee('Rewarded');
    }

    public function test_non_admin_cannot_access_referrals(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $response = $this->actingAs($user)->get(route('admin.referrals.index'));

        $response->assertForbidden();
    }

    public function test_index_filters_by_fraud(): void
    {
        $this->referral(Referral::STATUS_PENDING_VERIFICATION, ['is_fraud' => true, 'fraud_reason' => 'Suspicious IP']);

        $response = $this->actingAs($this->admin)->get(route('admin.referrals.index', ['fraud' => 1]));

        $response->assertOk();
        $response->assertSee('Fraud');
        $response->assertSee('Suspicious IP');
    }

    public function test_admin_can_view_referral_detail_with_credits_and_usages(): void
    {
        $referral = $this->referral(Referral::STATUS_REWARDED, ['finalized_at' => now()]);
        $credit = ReferralCredit::create([
            'user_id' => $this->referrer->id,
            'referral_id' => $referral->id,
            'amount' => 300,
            'remaining' => 300,
            'status' => ReferralCredit::STATUS_AVAILABLE,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.referrals.show', $referral->id));

        $response->assertOk();
        $response->assertSee('£3.00');
        $response->assertSee($credit->id);
        $response->assertSee('Available credit');
    }

    public function test_admin_can_void_pending_referral(): void
    {
        $referral = $this->referral(Referral::STATUS_PENDING_VERIFICATION);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.referrals.void', $referral->id), ['reason' => 'Invalid registration']);

        $response->assertRedirect();
        $referral->refresh();

        $this->assertSame(Referral::STATUS_CANCELLED, $referral->status);
        $this->assertNotNull($referral->finalized_at);
        $this->assertSame('Invalid registration', $referral->fraud_reason);
        $response->assertSessionHas('success');
    }

    public function test_voiding_referral_expires_available_credit(): void
    {
        $referral = $this->referral(Referral::STATUS_REWARDED_PENDING_HOLD, ['hold_until' => now()->addDays(7)]);
        ReferralCredit::create([
            'user_id' => $this->referrer->id,
            'referral_id' => $referral->id,
            'amount' => 300,
            'remaining' => 300,
            'status' => ReferralCredit::STATUS_AVAILABLE,
        ]);

        $this->actingAs($this->admin)->post(route('admin.referrals.void', $referral->id));

        $this->assertSame(0, $this->availableBalance($this->referrer));
        $this->assertSame(ReferralCredit::STATUS_EXPIRED, ReferralCredit::first()->status);
    }

    public function test_admin_cannot_void_final_referral(): void
    {
        $referral = $this->referral(Referral::STATUS_REWARDED, ['finalized_at' => now()]);

        $response = $this->actingAs($this->admin)->post(route('admin.referrals.void', $referral->id));

        $response->assertSessionHas('error');
        $this->assertSame(Referral::STATUS_REWARDED, $referral->fresh()->status);
    }
    public function test_admin_can_flag_and_clear_fraud(): void
    {
        $referral = $this->referral(Referral::STATUS_PENDING_VERIFICATION);

        $this->actingAs($this->admin)
            ->post(route('admin.referrals.flag-fraud', $referral->id), ['reason' => 'Suspicious IP match']);

        $referral->refresh();
        $this->assertTrue($referral->is_fraud);
        $this->assertSame('Suspicious IP match', $referral->fraud_reason);
        $this->assertNotNull($referral->flagged_at);

        $this->actingAs($this->admin)->post(route('admin.referrals.clear-fraud', $referral->id));

        $referral->refresh();
        $this->assertFalse($referral->is_fraud);
        $this->assertNull($referral->fraud_reason);
        $this->assertNull($referral->flagged_at);
    }

    public function test_admin_can_add_credit_to_balance(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.referrals.adjust-credit'), [
                'user_id' => $this->referrer->id,
                'delta' => 3,
                'reason' => 'Customer goodwill',
            ]);

        $this->assertSame(300, $this->availableBalance($this->referrer));

        $adjustment = Referral::where('referrer_user_id', $this->referrer->id)
            ->where('referral_code', 'like', 'ADJ-%')
            ->first();

        $this->assertNotNull($adjustment);
        $this->assertSame(Referral::STATUS_REWARDED, $adjustment->status);
    }

    public function test_admin_can_remove_credit_from_balance(): void
    {
        $this->referral(Referral::STATUS_REWARDED, ['finalized_at' => now()]);
        ReferralCredit::create([
            'user_id' => $this->referrer->id,
            'referral_id' => Referral::where('referrer_user_id', $this->referrer->id)->first()->id,
            'amount' => 500,
            'remaining' => 500,
            'status' => ReferralCredit::STATUS_AVAILABLE,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.referrals.adjust-credit'), [
                'user_id' => $this->referrer->id,
                'delta' => 3,
                'remove' => '1',
                'reason' => 'Double credit issued',
            ]);

        $this->assertSame(200, $this->availableBalance($this->referrer));
    }

    public function test_admin_cannot_remove_more_credit_than_balance(): void
    {
        $this->referral(Referral::STATUS_REWARDED, ['finalized_at' => now()]);
        ReferralCredit::create([
            'user_id' => $this->referrer->id,
            'referral_id' => Referral::where('referrer_user_id', $this->referrer->id)->first()->id,
            'amount' => 100,
            'remaining' => 100,
            'status' => ReferralCredit::STATUS_AVAILABLE,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.referrals.adjust-credit'), [
                'user_id' => $this->referrer->id,
                'delta' => 5,
                'remove' => '1',
                'reason' => 'Removal attempt',
            ]);

        $response->assertSessionHas('error');
        $this->assertSame(100, $this->availableBalance($this->referrer));
    }

    public function test_admin_actions_are_audited(): void
    {
        $referral = $this->referral(Referral::STATUS_PENDING_VERIFICATION);

        $this->actingAs($this->admin)
            ->post(route('admin.referrals.void', $referral->id), ['reason' => 'Manual review']);

        $this->assertDatabaseHas('admin_audits', [
            'user_id' => $this->admin->id,
            'model_type' => 'void',
            'model_id' => (string) $referral->id,
            'action' => 'POST admin/referrals/{id}/void',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.referrals.adjust-credit'), [
                'user_id' => $this->referrer->id,
                'delta' => 2,
                'reason' => 'Goodwill',
            ]);

        $this->assertDatabaseHas('admin_audits', [
            'user_id' => $this->admin->id,
            'model_type' => 'adjustCredit',
            'action' => 'POST admin/referrals/adjust-credit',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Referral;
use App\Models\ReferralCredit;
use App\Models\User;
use App\Services\ReferralService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function service(): ReferralService
    {
        return app(ReferralService::class);
    }

    private function creditFor(User $user, int $amount): ReferralCredit
    {
        return ReferralCredit::create([
            'user_id' => $user->id,
            'referral_id' => Referral::create([
                'referrer_user_id' => $user->id,
                'referral_code' => 'CODE' . random_int(100, 999),
                'status' => Referral::STATUS_REWARDED,
            ])->id,
            'amount' => $amount,
            'remaining' => $amount,
            'status' => ReferralCredit::STATUS_AVAILABLE,
        ]);
    }

    public function test_dashboard_creates_code_and_shows_code_and_link(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertOk();
        $user->refresh();

        $this->assertNotEmpty($user->referral_code);
        $response->assertSee($user->referral_code);
        $response->assertSee(route('register', ['ref' => $user->referral_code]));
    }

    public function test_dashboard_keeps_existing_code(): void
    {
        $user = User::factory()->create();
        $this->service()->ensureCode($user);
        $existingCode = $user->referral_code;

        $this->actingAs($user)->get(route('user.dashboard'));

        $this->assertSame($existingCode, $user->fresh()->referral_code);
    }

    public function test_dashboard_shows_available_balance(): void
    {
        $user = User::factory()->create();
        $this->creditFor($user, 1500);

        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertOk();
        $response->assertSee('£15.00');
    }

    public function test_dashboard_lists_referrals_with_status(): void
    {
        $referrer = User::factory()->create();
        $this->service()->ensureCode($referrer);
        $referred = User::factory()->create();

        Referral::create([
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $referred->id,
            'referral_code' => $referrer->referral_code,
            'status' => Referral::STATUS_REWARDED,
            'reward_amount' => 300,
            'finalized_at' => now(),
        ]);

        $response = $this->actingAs($referrer)->get(route('user.dashboard'));

        $response->assertOk();
        $response->assertSee($referred->name);
        $response->assertSee($referred->email);
        $response->assertSee('£3.00');
        $response->assertSee('Rewarded');
    }

    public function test_dashboard_shows_pending_referral_status(): void
    {
        $referrer = User::factory()->create();
        $this->service()->ensureCode($referrer);
        $referred = User::factory()->unverified()->create();

        Referral::create([
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $referred->id,
            'referral_code' => $referrer->referral_code,
            'status' => Referral::STATUS_REWARDED_PENDING_HOLD,
            'reward_amount' => 300,
            'hold_until' => now()->addDays(7),
        ]);

        $response = $this->actingAs($referrer)->get(route('user.dashboard'));

        $response->assertOk();
        $response->assertSee('On hold');
    }
}

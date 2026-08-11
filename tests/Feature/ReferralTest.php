<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\Referral;
use App\Models\ReferralCredit;
use App\Models\Setting;
use App\Models\User;
use App\Services\ReferralService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReferralTest extends TestCase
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

    private function service(): ReferralService
    {
        return app(ReferralService::class);
    }

    private function requestWithRef(string $code, array $server = []): Request
    {
        $request = Request::create('/register', 'POST', [], [], [], $server);
        $request->cookies->set('nashub_ref', $code);

        return $request;
    }

    public function test_registered_users_receive_unique_referral_codes(): void
    {
        $users = User::factory()->count(20)->create();

        foreach ($users as $user) {
            $this->service()->ensureCode($user);
        }

        $codes = User::whereNotNull('referral_code')->pluck('referral_code');

        $this->assertCount(20, $codes);
        $this->assertSame(20, $codes->unique()->count());
    }

    public function test_valid_ref_creates_pending_verification_referral(): void
    {
        $referrer = User::factory()->create();
        $this->service()->ensureCode($referrer);

        $referred = User::factory()->unverified()->create();

        $this->app->instance('request', $this->requestWithRef($referrer->referral_code));

        event(new Registered($referred));

        $this->assertDatabaseHas('referrals', [
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $referred->id,
            'referral_code' => $referrer->referral_code,
            'status' => Referral::STATUS_PENDING_VERIFICATION,
        ]);
    }

    public function test_attribution_ignored_when_disabled(): void
    {
        Setting::set('referral_enabled', '0');

        $referrer = User::factory()->create();
        $this->service()->ensureCode($referrer);

        $referred = User::factory()->unverified()->create();

        $this->service()->attemptAttribution($referred, $this->requestWithRef($referrer->referral_code));

        $this->assertDatabaseMissing('referrals', ['referred_user_id' => $referred->id]);
    }

    public function test_self_referral_from_same_device_is_rejected(): void
    {
        $referrer = User::factory()->create();
        $this->service()->ensureCode($referrer);

        DB::table('sessions')->insert([
            'id' => Str::random(40),
            'user_id' => $referrer->id,
            'ip_address' => '1.2.3.4',
            'user_agent' => 'ReferralAgent/1.0',
            'payload' => '[]',
            'last_activity' => now()->timestamp,
        ]);

        $referred = User::factory()->unverified()->create();

        $this->service()->attemptAttribution(
            $referred,
            $this->requestWithRef($referrer->referral_code, [
                'REMOTE_ADDR' => '1.2.3.4',
                'HTTP_USER_AGENT' => 'ReferralAgent/1.0',
            ])
        );

        $this->assertDatabaseMissing('referrals', ['referred_user_id' => $referred->id]);
    }

    public function test_self_referral_from_different_device_is_allowed(): void
    {
        $referrer = User::factory()->create();
        $this->service()->ensureCode($referrer);

        DB::table('sessions')->insert([
            'id' => Str::random(40),
            'user_id' => $referrer->id,
            'ip_address' => '9.9.9.9',
            'user_agent' => 'OtherBrowser/2.0',
            'payload' => '[]',
            'last_activity' => now()->timestamp,
        ]);

        $referred = User::factory()->unverified()->create();

        $this->service()->attemptAttribution(
            $referred,
            $this->requestWithRef($referrer->referral_code, [
                'REMOTE_ADDR' => '1.2.3.4',
                'HTTP_USER_AGENT' => 'ReferralAgent/1.0',
            ])
        );

        $this->assertDatabaseHas('referrals', [
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $referred->id,
        ]);
    }

    public function test_monthly_cap_blocks_attribution(): void
    {
        $referrer = User::factory()->create();
        $this->service()->ensureCode($referrer);

        for ($i = 0; $i < 5; $i++) {
            Referral::create([
                'referrer_user_id' => $referrer->id,
                'referred_user_id' => User::factory()->create()->id,
                'referral_code' => 'CAPCODE' . $i,
                'status' => Referral::STATUS_REWARDED,
            ]);
        }

        $referred = User::factory()->unverified()->create();

        $this->service()->attemptAttribution($referred, $this->requestWithRef($referrer->referral_code));

        $this->assertDatabaseMissing('referrals', ['referred_user_id' => $referred->id]);
    }

    public function test_verification_promotes_referral_to_pending_hold(): void
    {
        $referrer = User::factory()->create();
        $referred = User::factory()->unverified()->create();

        $referral = Referral::create([
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $referred->id,
            'referral_code' => 'SOMECODE',
            'status' => Referral::STATUS_PENDING_VERIFICATION,
        ]);

        event(new Verified($referred));

        $referral->refresh();

        $this->assertSame(Referral::STATUS_REWARDED_PENDING_HOLD, $referral->status);
        $this->assertSame(300, $referral->reward_amount);
        $this->assertNotNull($referral->hold_until);
    }

    public function test_reward_amount_uses_referrer_plan(): void
    {
        $this->assertSame(300, $this->service()->rewardAmountForPlan('subdomain'));
        $this->assertSame(1500, $this->service()->rewardAmountForPlan('custom_domain'));
    }

    public function test_finalize_command_credits_reward_after_hold(): void
    {
        $referrer = User::factory()->create();
        $referred = User::factory()->create();

        $referral = Referral::create([
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $referred->id,
            'referral_code' => 'SOMECODE',
            'status' => Referral::STATUS_REWARDED_PENDING_HOLD,
            'reward_amount' => 300,
            'hold_until' => now()->subDay(),
        ]);

        $this->artisan('referral:finalize-holds')->assertSuccessful();

        $this->assertDatabaseHas('referrals', [
            'id' => $referral->id,
            'status' => Referral::STATUS_REWARDED,
        ]);

        $this->assertDatabaseHas('referral_credits', [
            'user_id' => $referrer->id,
            'referral_id' => $referral->id,
            'amount' => 300,
            'remaining' => 300,
            'status' => ReferralCredit::STATUS_AVAILABLE,
        ]);
    }

    public function test_finalize_command_expires_when_hold_not_elapsed(): void
    {
        $referrer = User::factory()->create();
        $referred = User::factory()->create();

        $referral = Referral::create([
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $referred->id,
            'referral_code' => 'SOMECODE',
            'status' => Referral::STATUS_REWARDED_PENDING_HOLD,
            'reward_amount' => 300,
            'hold_until' => now()->addDay(),
        ]);

        $this->artisan('referral:finalize-holds')->assertSuccessful();

        $this->assertDatabaseHas('referrals', [
            'id' => $referral->id,
            'status' => Referral::STATUS_REWARDED_PENDING_HOLD,
        ]);

        $this->assertDatabaseMissing('referral_credits', ['referral_id' => $referral->id]);
    }

    public function test_finalize_command_expires_when_referred_user_suspended(): void
    {
        $referrer = User::factory()->create();
        $referred = User::factory()->create();
        Profile::create([
            'user_id' => $referred->id,
            'full_name' => 'Suspended User',
            'status' => 'suspended',
        ]);

        $referral = Referral::create([
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $referred->id,
            'referral_code' => 'SOMECODE',
            'status' => Referral::STATUS_REWARDED_PENDING_HOLD,
            'reward_amount' => 300,
            'hold_until' => now()->subDay(),
        ]);

        $this->artisan('referral:finalize-holds')->assertSuccessful();

        $this->assertDatabaseHas('referrals', [
            'id' => $referral->id,
            'status' => Referral::STATUS_EXPIRED,
        ]);

        $this->assertDatabaseMissing('referral_credits', ['referral_id' => $referral->id]);
    }

    public function test_middleware_sets_cookie_for_valid_ref(): void
    {
        $referrer = User::factory()->create();
        $this->service()->ensureCode($referrer);

        $this->get('/register?ref=' . $referrer->referral_code)
            ->assertCookie('nashub_ref');
    }
}

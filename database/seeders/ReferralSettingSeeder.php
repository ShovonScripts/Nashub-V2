<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class ReferralSettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::set('referral_enabled', config('referral.enabled') ? '1' : '0');
        Setting::set('referral_max_per_month', (string) config('referral.max_per_month'));
        Setting::set('referral_hold_days', (string) config('referral.hold_days'));
        Setting::set('referral_guard_self_referral', config('referral.guards.self_referral') ? '1' : '0');
        Setting::set('referral_guard_monthly_cap', config('referral.guards.monthly_cap') ? '1' : '0');
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            DefaultSettingsSeeder::class,
            DemoPortfolioSeeder::class,
            BlogPostSeeder::class,
            TestimonialSeeder::class,
            TestUsersSeeder::class,
            AddonSeeder::class,
            HeroSettingSeeder::class,
            ReferralSettingSeeder::class,
        ]);
    }
}

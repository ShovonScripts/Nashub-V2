<?php

namespace Database\Seeders;

use App\Models\HeroSetting;
use Illuminate\Database\Seeder;

class HeroSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'showcase' => [
                'title' => 'Portfolio Showcase',
                'subtitle' => 'Real portfolios. Real results. See what we create for our clients.',
            ],
            'pricing' => [
                'title' => 'Simple, Transparent Pricing',
                'subtitle' => 'Choose the plan that fits your needs. No hidden fees, cancel anytime.',
            ],
            'how-it-works' => [
                'title' => 'Your Portfolio in 3 Steps',
                'subtitle' => 'No coding. No design skills. Just fill in a form and we handle everything else.',
            ],
            'blog' => [
                'title' => 'Insights & Guides',
                'subtitle' => 'Tips, tutorials, and strategies to help you build a standout professional presence.',
            ],
            'contact' => [
                'title' => "Let's Talk",
                'subtitle' => 'Have a question or need help? Reach out through any channel below and we will get back to you promptly.',
            ],
        ];

        foreach ($defaults as $page => $data) {
            HeroSetting::updateOrCreate(
                ['page' => $page],
                $data
            );
        }
    }
}

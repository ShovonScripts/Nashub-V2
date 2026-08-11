<?php

namespace Database\Seeders;

use App\Models\Addon;
use Illuminate\Database\Seeder;

class AddonSeeder extends Seeder
{
    public function run(): void
    {
        Addon::query()->delete();

        $addons = [
            [
                'key' => 'visitor_notification',
                'name' => 'Website Visitor Notification',
                'description' => 'Get notified when someone visits your website with real-time alerts.',
                'price' => 0,
                'is_active' => true,
                'show_on_checkout' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'instant_visitor_alert',
                'name' => 'Instant Visitor Alert with Location',
                'description' => 'Notify instantly upon website visitors landing with both timing and location details.',
                'price' => 0,
                'is_active' => true,
                'show_on_checkout' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'auto_chatbot',
                'name' => 'Auto Chat Bot Reply',
                'description' => 'Automated chatbot that replies on your behalf to visitor inquiries.',
                'price' => 0,
                'is_active' => true,
                'show_on_checkout' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'cv_resume',
                'name' => 'Professional CV / Resume',
                'description' => 'A professionally designed CV or resume to showcase your skills and experience.',
                'price' => 0,
                'is_active' => true,
                'show_on_checkout' => true,
                'sort_order' => 4,
            ],
            [
                'key' => 'payment_gateway',
                'name' => 'Payment Gateway System',
                'description' => 'Accept payments online with a fully integrated payment gateway system.',
                'price' => 0,
                'is_active' => true,
                'show_on_checkout' => true,
                'sort_order' => 5,
            ],
            [
                'key' => 'professional_email',
                'name' => 'Professional Email',
                'description' => 'Get a professional email address matching your domain name.',
                'price' => 0,
                'is_active' => true,
                'show_on_checkout' => true,
                'sort_order' => 6,
            ],
            [
                'key' => 'digital_business_card',
                'name' => 'Digital Business Card',
                'description' => 'A modern digital business card to share your contact information effortlessly.',
                'price' => 0,
                'is_active' => true,
                'show_on_checkout' => true,
                'sort_order' => 7,
            ],
            [
                'key' => 'personal_dashboard',
                'name' => 'Personal Dashboard',
                'description' => 'A personal dashboard to manage your website, analytics, and activity in one place.',
                'price' => 0,
                'is_active' => true,
                'show_on_checkout' => true,
                'sort_order' => 8,
            ],
            [
                'key' => 'whatsapp_telegram',
                'name' => 'WhatsApp / Telegram Integration',
                'description' => 'Integrate WhatsApp or Telegram for instant messaging and notifications.',
                'price' => 0,
                'is_active' => true,
                'show_on_checkout' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($addons as $addon) {
            Addon::create($addon);
        }
    }
}

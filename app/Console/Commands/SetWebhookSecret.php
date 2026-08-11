<?php

namespace App\Console\Commands;

use App\Models\Setting;
use Illuminate\Console\Command;

class SetWebhookSecret extends Command
{
    protected $signature = 'nashub:set-webhook-secret {secret : The Stripe webhook signing secret (whsec_...)}';

    protected $description = 'Store the Stripe webhook signing secret encrypted in the database';

    public function handle()
    {
        $secret = $this->argument('secret');

        if (!str_starts_with($secret, 'whsec_')) {
            $this->error('Invalid webhook secret. It should start with "whsec_".');
            $this->newLine();
            $this->line('Get your real secret from: https://dashboard.stripe.com/webhooks');
            $this->line('Click on your webhook endpoint → "Signing secret" → Reveal → Copy');
            return 1;
        }

        Setting::set('stripe_webhook_secret', $secret);

        $this->info('Stripe webhook secret stored successfully.');

        $this->warn('Also remove the placeholder from your .env file:');
        $this->line('  Set STRIPE_WEBHOOK_SECRET= (empty) in your .env');

        return 0;
    }
}

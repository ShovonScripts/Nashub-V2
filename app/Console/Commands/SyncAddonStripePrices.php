<?php

namespace App\Console\Commands;

use App\Models\Addon;
use Illuminate\Console\Command;
use Stripe\StripeClient;

class SyncAddonStripePrices extends Command
{
    protected $signature = 'addons:sync-stripe';
    protected $description = 'Create Stripe products and prices for paid add-ons missing stripe_price_id';

    public function handle()
    {
        $this->info('Checking for paid add-ons missing Stripe Price IDs...');

        $addons = Addon::where('price', '>', 0)
            ->whereNull('stripe_price_id')
            ->get();

        if ($addons->isEmpty()) {
            $this->info('All paid add-ons already have Stripe Price IDs. Nothing to do.');
            return 0;
        }

        $stripe = new StripeClient(config('cashier.secret'));
        $count = 0;

        foreach ($addons as $addon) {
            $this->line("Processing: {$addon->name}...");

            $effectivePrice = $addon->offer_price !== null && $addon->offer_starts_at && $addon->offer_ends_at
                ? $addon->offer_price : $addon->price;

            try {
                $product = $stripe->products->create([
                    'name' => $addon->name,
                    'description' => $addon->description,
                ]);

                $stripePrice = $stripe->prices->create([
                    'product' => $product->id,
                    'unit_amount' => $effectivePrice,
                    'currency' => config('cashier.currency'),
                ]);

                $addon->update(['stripe_price_id' => $stripePrice->id]);

                $this->info("  Created price {$stripePrice->id} for '{$addon->name}'");
                $count++;
            } catch (\Exception $e) {
                $this->error("  Failed for '{$addon->name}': {$e->getMessage()}");
            }
        }

        $this->info("Synced {$count} add-on(s) to Stripe.");

        return 0;
    }
}

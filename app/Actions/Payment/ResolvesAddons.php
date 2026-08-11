<?php

namespace App\Actions\Payment;

use App\Models\Payment;use App\Models\Addon;
use App\Models\AddonUser;

trait ResolvesAddons
{
    protected function resolvePaidAddons($user, array $addonIds, array &$freeAddons): array
    {
        $addons = Addon::active()->whereIn('id', $addonIds)->get();
        $ownedAddonIds = AddonUser::where('user_id', $user->id)
            ->whereNotNull('purchased_at')
            ->pluck('addon_id')
            ->toArray();
        $entries = [];

        foreach ($addons as $addon) {
            if (in_array($addon->id, $ownedAddonIds)) {
                continue;
            }

            $effectivePrice = $addon->effective_price;

            if ($effectivePrice === 0) {
                $freeAddons[] = $addon;
                continue;
            }

            $entries[] = [
                'addon' => $addon,
                'price' => $effectivePrice,
            ];
        }

        return $entries;
    }

    protected function applyAddonLineItems(array $entries, array &$items, array &$paymentsData): void
    {
        foreach ($entries as $entry) {
            $addon = $entry['addon'];
            $priceId = $addon->stripe_price_id;
            if (!$priceId) {
                throw new \Exception("No Stripe Price ID configured for add-on: '{$addon->name}'.");
            }

            $items[$priceId] = 1;
            $paymentsData[] = [
                'amount' => $entry['price'],
                'type' => Payment::TYPE_ADDON_PURCHASE,
                'plan_type' => 'addon',
                '_addon_id' => $addon->id,
            ];
        }
    }
}

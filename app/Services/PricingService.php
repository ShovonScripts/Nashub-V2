<?php

namespace App\Services;

use App\Models\Setting;

class PricingService
{
    private ?array $all = null;

    public function getAll(): array
    {
        if ($this->all !== null) {
            return $this->all;
        }

        $defaults = config('nashub.pricing', []);

        $db = Setting::get('pricing', null);
        if ($db === null) {
            $this->all = $defaults;
            return $this->all;
        }

        $db = json_decode($db, true);
        if (!is_array($db)) {
            $this->all = $defaults;
            return $this->all;
        }

        $this->all = array_replace_recursive($defaults, $db);
        return $this->all;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $keys = explode('.', $key);
        $value = $this->getAll();
        foreach ($keys as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }

    public function getPlan(string $plan): ?array
    {
        return $this->get($plan);
    }

    public function save(array $pricingData): void
    {
        $existing = $this->getAll();
        $merged = array_replace_recursive($existing, $pricingData);
        Setting::set('pricing', json_encode($merged));
        $this->all = null;
    }
}

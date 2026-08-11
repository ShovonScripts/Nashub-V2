<?php

use App\Services\PricingService;

if (!function_exists('pricing')) {
    function pricing(?string $key = null, mixed $default = null): mixed
    {
        $service = app(PricingService::class);

        if ($key === null) {
            return $service->getAll();
        }

        return $service->get($key, $default);
    }
}

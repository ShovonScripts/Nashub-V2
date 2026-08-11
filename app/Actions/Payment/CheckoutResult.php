<?php

namespace App\Actions\Payment;

class CheckoutResult
{
    public function __construct(
        public bool $success = true,
        public ?string $error = null,
        public ?string $redirectRoute = null,
        public array $items = [],
        public array $paymentsData = [],
        public array $metadata = [],
        public array $freeAddons = [],
        public ?int $couponId = null,
        public ?string $couponCode = null,
        public int $originalAmount = 0,
        public int $discountAmount = 0,
        public int $finalAmount = 0,
    ) {}

    public static function error(string $message, ?string $redirectRoute = null): self
    {
        return new self(success: false, error: $message, redirectRoute: $redirectRoute);
    }

    public function hasZeroAmount(): bool
    {
        return $this->finalAmount === 0;
    }
}

<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'amount' => fake()->numberBetween(500, 50000),
            'currency' => 'gbp',
            'type' => fake()->randomElement(['setup_fee', 'maintenance', 'addon_purchase']),
            'status' => 'completed',
            'stripe_session_id' => 'cs_test_' . fake()->uuid(),
        ];
    }
}

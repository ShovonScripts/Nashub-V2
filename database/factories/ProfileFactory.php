<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'full_name' => fake()->name(),
            'profession' => fake()->jobTitle(),
            'bio' => fake()->paragraph(),
            'slug' => fake()->unique()->slug(2),
            'status' => 'draft',
        ];
    }

    public function live(): static
    {
        return $this->state(fn (array $attrs) => ['status' => 'live']);
    }
}

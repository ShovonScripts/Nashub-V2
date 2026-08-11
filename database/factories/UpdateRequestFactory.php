<?php

namespace Database\Factories;

use App\Models\UpdateRequest;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UpdateRequestFactory extends Factory
{
    protected $model = UpdateRequest::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'profile_id' => Profile::factory(),
            'request_type' => 'minor_update',
            'description' => fake()->paragraph(),
            'status' => 'pending',
            'is_free_update' => true,
        ];
    }
}

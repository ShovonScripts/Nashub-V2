<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApplicationFactory extends Factory
{
    protected $model = Application::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'profile_id' => Profile::factory(),
            'status' => 'submitted',
            'submitted_at' => now(),
        ];
    }
}

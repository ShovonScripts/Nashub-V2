<?php

namespace Database\Factories;

use App\Models\Media;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MediaFactory extends Factory
{
    protected $model = Media::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'profile_id' => Profile::factory(),
            'file_path' => 'media/test-' . fake()->uuid() . '.jpg',
            'file_type' => 'project_image',
            'original_name' => fake()->word() . '.jpg',
            'mime_type' => 'image/jpeg',
            'size' => fake()->numberBetween(1000, 5000000),
        ];
    }
}

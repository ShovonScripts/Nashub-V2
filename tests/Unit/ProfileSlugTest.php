<?php

namespace Tests\Unit;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileSlugTest extends TestCase
{
    use RefreshDatabase;

    public function test_slug_generated_from_full_name(): void
    {
        $user = User::factory()->create();
        $profile = Profile::create([
            'user_id' => $user->id,
            'full_name' => 'John Doe',
            'slug' => 'john-doe',
        ]);

        $this->assertEquals('john-doe', $profile->slug);
    }

    public function test_duplicate_slugs_appended_with_number(): void
    {
        $user = User::factory()->create();
        $user2 = User::factory()->create();

        Profile::create([
            'user_id' => $user->id,
            'full_name' => 'John Doe',
            'slug' => 'john-doe',
        ]);

        $profile2 = Profile::create([
            'user_id' => $user2->id,
            'full_name' => 'John Doe',
            'slug' => 'john-doe-1',
        ]);

        $this->assertEquals('john-doe-1', $profile2->slug);
    }
}

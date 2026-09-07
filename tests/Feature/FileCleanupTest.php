<?php

namespace Tests\Feature;

use App\Models\Addon;
use App\Models\BlogPost;
use App\Models\Media;
use App\Models\Profile;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileCleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_cleanup_command_registered(): void
    {
        $this->assertTrue(array_key_exists('app:cleanup-orphan-files', \Artisan::all()));
    }

    public function test_cleanup_deletes_orphan_files_but_keeps_referenced_files(): void
    {
        Storage::fake('public');
        $uploadsRoot = storage_path('framework/testing/uploads-tmp');
        config(['nashub.uploads_directory' => $uploadsRoot]);
        File::ensureDirectoryExists($uploadsRoot);

        $user = User::factory()->create();

        // --- Referenced files (must be kept) ---
        Addon::create([
            'name' => 'Kept Addon',
            'key' => 'kept-addon',
            'price' => 100,
            'image' => 'addons/kept-addon.jpg',
        ]);
        Storage::disk('public')->put('addons/kept-addon.jpg', 'image-a');

        $referencedMedia = 'users/1/avatar/avatar.jpg';
        Storage::disk('public')->put($referencedMedia, 'image-b');
        Media::create([
            'user_id' => $user->id,
            'file_path' => $referencedMedia,
            'file_type' => 'avatar',
            'original_name' => 'avatar.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 100,
        ]);

        $referencedUpload = '/uploads/logo_kept.png';
        File::put($uploadsRoot . '/logo_kept.png', 'logo');
        Setting::set('site_logo', $referencedUpload);

        // --- Orphan files (must be deleted) ---
        Storage::disk('public')->put('addons/orphan-addon.jpg', 'image-c');
        Storage::disk('public')->put('blog/images/orphan-blog.png', 'image-d');
        Storage::disk('public')->put('users/2/avatar/orphan.png', 'image-e');
        File::put($uploadsRoot . '/old_logo.png', 'old-log');
        File::ensureDirectoryExists($uploadsRoot . '/empty-branding');

        $this->artisan('app:cleanup-orphan-files')
            ->expectsOutputToContain('Deleted 3 storage file(s) and 1 upload file(s)')
            ->assertSuccessful();

        // Referenced files survived
        $this->assertTrue(Storage::disk('public')->exists('addons/kept-addon.jpg'));
        $this->assertTrue(Storage::disk('public')->exists($referencedMedia));
        $this->assertFileExists($uploadsRoot . '/logo_kept.png');

        // Orphans removed
        $this->assertFalse(Storage::disk('public')->exists('addons/orphan-addon.jpg'));
        $this->assertFalse(Storage::disk('public')->exists('blog/images/orphan-blog.png'));
        $this->assertFalse(Storage::disk('public')->exists('users/2/avatar/orphan.png'));
        $this->assertFileDoesNotExist($uploadsRoot . '/old_logo.png');

        File::deleteDirectory($uploadsRoot);
    }

    public function test_deleting_addon_removes_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('addons/to-delete.jpg', 'data');

        $addon = Addon::create([
            'name' => 'Test Addon',
            'key' => 'test-addon',
            'price' => 1000,
            'image' => 'addons/to-delete.jpg',
        ]);

        $addon->delete();

        $this->assertFalse(Storage::disk('public')->exists('addons/to-delete.jpg'));
    }

    public function test_deleting_blog_post_removes_featured_and_inline_images(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('blog/featured/featured.jpg', 'data');
        Storage::disk('public')->put('blog/images/inline.jpg', 'data');
        Storage::disk('public')->put('blog/og/og.jpg', 'data');

        $post = BlogPost::factory()->create([
            'featured_image' => 'blog/featured/featured.jpg',
            'og_image' => 'blog/og/og.jpg',
            'content' => '<p>Hello <img src="/storage/blog/images/inline.jpg"></p>',
        ]);

        $post->delete();

        $this->assertFalse(Storage::disk('public')->exists('blog/featured/featured.jpg'));
        $this->assertFalse(Storage::disk('public')->exists('blog/og/og.jpg'));
        $this->assertFalse(Storage::disk('public')->exists('blog/images/inline.jpg'));
    }

    public function test_deleting_profile_removes_showcase_and_uploaded_media(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile-showcase/showcase.png', 'data');
        Storage::disk('public')->put('users/1/avatar/avatar.png', 'data');

        $user = User::factory()->create();
        $profile = Profile::create([
            'user_id' => $user->id,
            'full_name' => 'Test User',
            'slug' => 'test-user',
            'showcase_image' => 'profile-showcase/showcase.png',
        ]);

        Media::create([
            'user_id' => $user->id,
            'profile_id' => $profile->id,
            'file_path' => 'users/1/avatar/avatar.png',
            'file_type' => 'avatar',
            'original_name' => 'avatar.png',
            'mime_type' => 'image/png',
            'size' => 100,
        ]);

        $profile->delete();

        $this->assertFalse(Storage::disk('public')->exists('profile-showcase/showcase.png'));
        $this->assertFalse(Storage::disk('public')->exists('users/1/avatar/avatar.png'));
        $this->assertDatabaseMissing('media', [
            'profile_id' => $profile->id,
        ]);
    }
}
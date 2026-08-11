<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Profile;
use App\Models\Application;
use App\Models\UpdateRequest;
use App\Models\Media;
use App\Models\BlogPost;
use App\Models\BlogComment;
use App\Models\BlogLike;
use App\Models\ProfileSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Profile $profile;

    protected function setUp(): void
    {
        parent::setUp();

        \App\Models\Setting::set('site_name', 'NasHub');
        \App\Models\Setting::set('site_description', 'Test description');
        \App\Models\Setting::set('stripe_key', 'pk_test_xxx');
        \App\Models\Setting::set('stripe_secret', 'sk_test_xxx');
        \App\Models\Setting::set('stripe_price_id_monthly', 'price_test_monthly');

        $this->user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $this->profile = Profile::create([
            'user_id' => $this->user->id,
            'full_name' => 'Test User',
            'profession' => 'Developer',
            'bio' => 'A test bio',
            'phone' => '1234567890',
            'location' => 'London',
            'status' => 'draft',
        ]);
    }

    public function test_guest_can_view_home_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_guest_can_view_pricing_page(): void
    {
        $response = $this->get('/pricing');

        $response->assertStatus(200);
    }

    public function test_guest_can_view_showcase_page(): void
    {
        $response = $this->get('/showcase');

        $response->assertStatus(200);
    }

    public function test_guest_can_view_contact_page(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
    }

    public function test_guest_can_submit_contact_form(): void
    {
        $response = $this->post('/contact', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Test Subject',
            'message' => 'This is a test message.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_submissions', [
            'email' => 'john@example.com',
            'subject' => 'Test Subject',
        ]);
    }

    public function test_guest_can_view_blog_index(): void
    {
        $post = BlogPost::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get('/blog');

        $response->assertStatus(200);
        $response->assertSee($post->title);
    }

    public function test_guest_cannot_view_draft_blog_post(): void
    {
        $post = BlogPost::factory()->create([
            'status' => 'draft',
        ]);

        $response = $this->get("/blog/{$post->slug}");

        $response->assertStatus(404);
    }

    public function test_guest_can_view_published_blog_post(): void
    {
        $post = BlogPost::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get("/blog/{$post->slug}");

        $response->assertStatus(200);
        $response->assertSee($post->title);
    }

    public function test_guest_cannot_like_blog_post(): void
    {
        $post = BlogPost::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->post("/blog/{$post->id}/like");

        $response->assertRedirect('/login');
    }

    public function test_guest_can_view_live_portfolio(): void
    {
        $liveProfile = Profile::create([
            'user_id' => $this->user->id,
            'full_name' => 'Portfolio User',
            'profession' => 'Designer',
            'slug' => 'portfolio-user',
            'status' => 'live',
        ]);

        $response = $this->get("/portfolio/{$liveProfile->slug}");

        $response->assertStatus(200);
        $response->assertSee($liveProfile->full_name);
    }

    public function test_authenticated_user_can_view_dashboard(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/dashboard');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_create_profile(): void
    {
        $this->profile->delete();

        $response = $this->actingAs($this->user)
            ->from('/user/profile/create')
            ->post('/user/profile', [
                'full_name' => 'New Name',
                'profession' => 'New Profession',
                'bio' => 'Updated bio',
                'phone' => '0987654321',
                'location' => 'Manchester',
            ]);

        $response->assertRedirect(route('user.profile.edit'));
        $this->assertDatabaseHas('profiles', [
            'user_id' => $this->user->id,
            'full_name' => 'New Name',
            'status' => 'draft',
        ]);
    }

    public function test_authenticated_user_can_view_profile_create(): void
    {
        $this->profile->delete();

        $response = $this->actingAs($this->user)
            ->get('/user/profile/create');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_edit_profile(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/profile/edit');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_update_profile(): void
    {
        $response = $this->actingAs($this->user)
            ->patch('/user/profile', [
                'full_name' => 'Updated Name',
                'profession' => 'Updated Profession',
                'bio' => 'Updated bio text',
                'phone' => '1111111111',
                'location' => 'Birmingham',
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('profiles', [
            'id' => $this->profile->id,
            'full_name' => 'Updated Name',
        ]);
    }

    public function test_authenticated_user_can_save_profile_section(): void
    {
        $response = $this->actingAs($this->user)
            ->post('/user/profile/sections', [
                'section_type' => 'experience',
                'content' => json_encode(['company' => 'Acme', 'role' => 'Developer']),
                'order' => 1,
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('profile_sections', [
            'profile_id' => $this->profile->id,
            'section_type' => 'experience',
        ]);
    }

    public function test_authenticated_user_can_delete_profile_section(): void
    {
        $section = ProfileSection::create([
            'profile_id' => $this->profile->id,
            'section_type' => 'education',
            'content' => json_encode(['degree' => 'BSc']),
            'order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->delete("/user/profile/sections/{$section->id}");

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('profile_sections', ['id' => $section->id]);
    }

    public function test_authenticated_user_can_delete_profile(): void
    {
        $response = $this->actingAs($this->user)
            ->delete('/user/profile');

        $response->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseMissing('profiles', ['id' => $this->profile->id]);
    }

    public function test_authenticated_user_can_view_applications(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/applications');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_create_application(): void
    {
        $response = $this->actingAs($this->user)
            ->from('/user/applications/create')
            ->post('/user/applications', []);

        $response->assertRedirect(route('user.payments.checkout', ['type' => 'setup_fee']));
        $this->assertDatabaseHas('applications', [
            'user_id' => $this->user->id,
            'profile_id' => $this->profile->id,
            'status' => 'submitted',
        ]);
    }

    public function test_authenticated_user_cannot_create_duplicate_application(): void
    {
        Application::create([
            'user_id' => $this->user->id,
            'profile_id' => $this->profile->id,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->from('/user/applications/create')
            ->post('/user/applications', []);

        $response->assertRedirect('/user/applications/create');
        $this->assertDatabaseCount('applications', 1);
    }

    public function test_authenticated_user_can_view_single_application(): void
    {
        $application = Application::create([
            'user_id' => $this->user->id,
            'profile_id' => $this->profile->id,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->get("/user/applications/{$application->id}");

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_cancel_recent_application(): void
    {
        $application = Application::create([
            'user_id' => $this->user->id,
            'profile_id' => $this->profile->id,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->delete("/user/applications/{$application->id}");

        $response->assertRedirect(route('user.applications.index'));
        $this->assertDatabaseMissing('applications', ['id' => $application->id]);
    }

    public function test_authenticated_user_can_view_update_requests(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/update-requests');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_create_free_update_request(): void
    {
        $response = $this->actingAs($this->user)
            ->post('/user/update-requests', [
                'request_type' => 'minor_update',
                'description' => 'Please update my portfolio',
            ]);

        $response->assertRedirect(route('user.update-requests.index'));
        $this->assertDatabaseHas('update_requests', [
            'user_id' => $this->user->id,
            'profile_id' => $this->profile->id,
            'request_type' => 'minor_update',
            'is_free_update' => 1,
            'status' => 'pending',
        ]);
    }

    public function test_authenticated_user_cannot_use_multiple_free_updates_in_one_month(): void
    {
        UpdateRequest::create([
            'user_id' => $this->user->id,
            'profile_id' => $this->profile->id,
            'request_type' => 'minor_update',
            'description' => 'First free update',
            'is_free_update' => true,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->user)
            ->post('/user/update-requests', [
                'request_type' => 'minor_update',
                'description' => 'Second update',
            ]);

        $this->assertNotEquals(
            route('user.update-requests.index'),
            $response->getTargetUrl()
        );
    }

    public function test_authenticated_user_can_view_single_update_request(): void
    {
        $updateRequest = UpdateRequest::create([
            'user_id' => $this->user->id,
            'profile_id' => $this->profile->id,
            'request_type' => 'minor_update',
            'description' => 'Test update',
            'is_free_update' => true,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->get("/user/update-requests/{$updateRequest->id}");

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_view_media_index(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/media');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_is_redirected_from_media_create_to_index(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/media/create');

        $response->assertRedirect('/user/media');
    }

    public function test_authenticated_user_can_upload_media(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('avatar.jpg');

        $response = $this->actingAs($this->user)
            ->post('/user/media', [
                'file' => $file,
                'file_type' => 'avatar',
            ]);

        $response->assertSessionHas('success');
    }

    public function test_authenticated_user_can_view_payments_page(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/payments');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_view_packages_choose_page(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/packages/choose');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_choose_subdomain_package(): void
    {
        $response = $this->actingAs($this->user)
            ->post('/user/packages', [
                'domain_type' => 'subdomain',
                'slug' => 'my-new-portfolio',
            ]);

        $response->assertRedirect(route('user.payments.checkout', ['type' => 'setup_fee', 'plan' => 'subdomain']));
        $this->assertDatabaseHas('profiles', [
            'id' => $this->profile->id,
            'slug' => 'my-new-portfolio',
            'domain_type' => 'subdomain',
            'portfolio_url' => 'https://my-new-portfolio.nashub.uk',
        ]);
    }

    public function test_authenticated_user_can_like_blog_post(): void
    {
        $post = BlogPost::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->post("/blog/{$post->id}/like");

        $this->assertDatabaseHas('blog_likes', [
            'user_id' => $this->user->id,
            'blog_post_id' => $post->id,
        ]);
    }

    public function test_authenticated_user_can_unlike_blog_post(): void
    {
        $post = BlogPost::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        BlogLike::create([
            'user_id' => $this->user->id,
            'blog_post_id' => $post->id,
        ]);

        $response = $this->actingAs($this->user)
            ->post("/blog/{$post->id}/like");

        $this->assertDatabaseMissing('blog_likes', [
            'user_id' => $this->user->id,
            'blog_post_id' => $post->id,
        ]);
    }

    public function test_authenticated_user_can_comment_on_blog_post(): void
    {
        $post = BlogPost::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->post("/blog/{$post->id}/comments", [
                'content' => 'Great post!',
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('blog_comments', [
            'user_id' => $this->user->id,
            'blog_post_id' => $post->id,
            'content' => 'Great post!',
        ]);
    }

    public function test_authenticated_user_can_delete_own_comment(): void
    {
        $post = BlogPost::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $comment = BlogComment::create([
            'user_id' => $this->user->id,
            'blog_post_id' => $post->id,
            'content' => 'My comment',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->user)
            ->delete("/blog/{$post->id}/comments/{$comment->id}");

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('blog_comments', ['id' => $comment->id]);
    }

    public function test_authenticated_user_cannot_delete_others_comment(): void
    {
        $otherUser = User::factory()->create();
        $post = BlogPost::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $comment = BlogComment::create([
            'user_id' => $otherUser->id,
            'blog_post_id' => $post->id,
            'content' => "Someone else's comment",
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->user)
            ->delete("/blog/{$post->id}/comments/{$comment->id}");

        $this->assertDatabaseHas('blog_comments', ['id' => $comment->id]);
    }

    public function test_authenticated_user_can_download_resume_pdf(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/profile/resume/pdf');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_how_it_works_page_loads(): void
    {
        $response = $this->get('/how-it-works');

        $response->assertStatus(200);
    }

    public function test_showcase_only_shows_live_profiles(): void
    {
        $draftProfile = Profile::create([
            'user_id' => $this->user->id,
            'full_name' => 'Draft Profile',
            'profession' => 'Draft',
            'slug' => 'draft-profile',
            'status' => 'draft',
        ]);

        $response = $this->get('/showcase');

        $response->assertStatus(200);
        $response->assertDontSee($draftProfile->full_name);
    }

    public function test_contact_form_validation_fails_without_name(): void
    {
        $response = $this->post('/contact', [
            'email' => 'test@example.com',
            'subject' => 'Subject',
            'message' => 'Message',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_dashboard_shows_profile_status(): void
    {
        $response = $this->actingAs($this->user)
            ->get('/user/dashboard');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_view_media_show(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('test.jpg');
        $path = $file->store('media', 'public');

        $media = Media::create([
            'user_id' => $this->user->id,
            'profile_id' => $this->profile->id,
            'file_path' => $path,
            'file_type' => 'project_image',
            'original_name' => 'test.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1024,
        ]);

        $response = $this->actingAs($this->user)
            ->get("/user/media/{$media->id}");

        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/user/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_unverified_user_cannot_access_user_routes(): void
    {
        $unverifiedUser = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($unverifiedUser)
            ->get('/user/dashboard');

        $response->assertRedirect(route('verification.notice'));
    }

    public function test_guest_cannot_view_portfolio_with_draft_status(): void
    {
        $response = $this->get("/portfolio/{$this->profile->slug}");

        $response->assertStatus(404);
    }

    public function test_blog_shows_published_posts_only(): void
    {
        BlogPost::factory()->create([
            'title' => 'Draft Post',
            'status' => 'draft',
        ]);

        BlogPost::factory()->create([
            'title' => 'Published Post',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get('/blog');

        $response->assertSee('Published Post');
        $response->assertDontSee('Draft Post');
    }
}

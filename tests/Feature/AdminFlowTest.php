<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Profile;
use App\Models\Application;
use App\Models\UpdateRequest;
use App\Models\Media;
use App\Models\BlogPost;
use App\Models\BlogComment;
use App\Models\ContactSubmission;
use App\Models\Setting;
use App\Models\SeoSetting;
use App\Models\Testimonial;
use App\Models\ProfileSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $regularUser;
    private Profile $profile;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('site_name', 'NasHub');
        Setting::set('stripe_key', 'pk_test_xxx');
        Setting::set('stripe_secret', 'sk_test_xxx');
        Setting::set('stripe_price_id_monthly', 'price_test_monthly');

        $this->admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->regularUser = User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@test.com',
            'email_verified_at' => now(),
        ]);

        $this->profile = Profile::create([
            'user_id' => $this->regularUser->id,
            'full_name' => 'Regular User',
            'profession' => 'Developer',
            'bio' => 'Bio text',
            'slug' => 'regular-user',
            'status' => 'draft',
        ]);
    }

    // === ACCESS CONTROL ===

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->regularUser)
            ->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    // === USER MANAGEMENT ===

    public function test_admin_can_view_users_list(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee($this->regularUser->name);
    }

    public function test_admin_can_view_user_create_form(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/users/create');

        $response->assertStatus(200);
    }

    public function test_admin_can_create_user(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/users', [
                'name' => 'New User',
                'email' => 'newuser@test.com',
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'newuser@test.com',
            'name' => 'New User',
        ]);
    }

    public function test_admin_can_view_user(): void
    {
        $response = $this->actingAs($this->admin)
            ->get("/admin/users/{$this->regularUser->id}");

        $response->assertStatus(200);
        $response->assertSee($this->regularUser->name);
    }

    public function test_admin_can_edit_user(): void
    {
        $response = $this->actingAs($this->admin)
            ->get("/admin/users/{$this->regularUser->id}/edit");

        $response->assertStatus(200);
    }

    public function test_admin_can_update_user(): void
    {
        $response = $this->actingAs($this->admin)
            ->put("/admin/users/{$this->regularUser->id}", [
                'name' => 'Updated Name',
                'email' => 'user@test.com',
            ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $this->regularUser->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_admin_can_toggle_user_status(): void
    {
        $this->profile->update(['status' => 'live']);

        $response = $this->actingAs($this->admin)
            ->post("/admin/users/{$this->regularUser->id}/toggle-status");

        $response->assertSessionHas('success');
        $this->assertEquals('suspended', $this->profile->fresh()->status);
    }

    public function test_admin_can_delete_user(): void
    {
        $response = $this->actingAs($this->admin)
            ->delete("/admin/users/{$this->regularUser->id}");

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $this->regularUser->id]);
    }

    // === ADMIN MANAGEMENT ===

    public function test_admin_can_view_admins_list(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/admins');

        $response->assertStatus(200);
    }

    public function test_admin_can_create_admin(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/admins', [
                'name' => 'New Admin',
                'email' => 'newadmin@test.com',
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

        $response->assertRedirect(route('admin.admins.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'newadmin@test.com',
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_edit_other_admin(): void
    {
        $otherAdmin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get("/admin/admins/{$otherAdmin->id}/edit");

        $response->assertStatus(200);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $response = $this->actingAs($this->admin)
            ->delete("/admin/admins/{$this->admin->id}");

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_can_delete_other_admin(): void
    {
        $otherAdmin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->delete("/admin/admins/{$otherAdmin->id}");

        $this->assertDatabaseMissing('users', ['id' => $otherAdmin->id]);
    }

    // === PROFILE MANAGEMENT ===

    public function test_admin_can_view_profiles_list(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/profiles');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_profile(): void
    {
        $response = $this->actingAs($this->admin)
            ->get("/admin/profiles/{$this->profile->slug}");

        $response->assertStatus(200);
        $response->assertSee($this->profile->full_name);
    }

    public function test_admin_can_edit_profile(): void
    {
        $response = $this->actingAs($this->admin)
            ->get("/admin/profiles/{$this->profile->slug}/edit");

        $response->assertStatus(200);
    }

    public function test_admin_can_update_profile(): void
    {
        $response = $this->actingAs($this->admin)
            ->put("/admin/profiles/{$this->profile->slug}", [
                'user_id' => $this->regularUser->id,
                'full_name' => 'Updated Profile Name',
                'profession' => 'Updated Dev',
                'status' => 'live',
            ]);

        $response->assertRedirect(route('admin.profiles.index'));
        $this->assertDatabaseHas('profiles', [
            'id' => $this->profile->id,
            'full_name' => 'Updated Profile Name',
            'status' => 'live',
        ]);
    }

    public function test_admin_can_delete_profile(): void
    {
        $response = $this->actingAs($this->admin)
            ->delete("/admin/profiles/{$this->profile->slug}");

        $response->assertRedirect(route('admin.profiles.index'));
        $this->assertDatabaseMissing('profiles', ['id' => $this->profile->id]);
    }

    // === APPLICATION MANAGEMENT (APPROVAL FLOW) ===

    private function buildApplication(string $status = 'submitted'): Application
    {
        return Application::create([
            'user_id' => $this->regularUser->id,
            'profile_id' => $this->profile->id,
            'status' => $status,
            'submitted_at' => now(),
        ]);
    }

    public function test_admin_can_view_applications_list(): void
    {
        $this->buildApplication();

        $response = $this->actingAs($this->admin)
            ->get('/admin/applications');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_application(): void
    {
        $application = $this->buildApplication();

        $response = $this->actingAs($this->admin)
            ->get("/admin/applications/{$application->id}");

        $response->assertStatus(200);
    }

    public function test_admin_can_approve_application(): void
    {
        $application = $this->buildApplication();

        $response = $this->actingAs($this->admin)
            ->post("/admin/applications/{$application->id}/approve");

        $response->assertSessionHas('success');
        $this->assertEquals('approved', $application->fresh()->status);
        $this->assertEquals('approved', $this->profile->fresh()->status);
    }

    public function test_admin_can_publish_application(): void
    {
        $application = $this->buildApplication('approved');
        $this->profile->update(['status' => 'approved']);

        $response = $this->actingAs($this->admin)
            ->post("/admin/applications/{$application->id}/publish");

        $response->assertSessionHas('success');
        $this->assertEquals('published', $application->fresh()->status);
        $this->assertEquals('live', $this->profile->fresh()->status);
    }

    public function test_admin_cannot_publish_unapproved_application(): void
    {
        $application = $this->buildApplication('submitted');

        $response = $this->actingAs($this->admin)
            ->post("/admin/applications/{$application->id}/publish");

        $this->assertEquals('submitted', $application->fresh()->status);
    }

    public function test_admin_can_reject_application(): void
    {
        $application = $this->buildApplication();

        $response = $this->actingAs($this->admin)
            ->post("/admin/applications/{$application->id}/reject");

        $response->assertSessionHas('success');
        $this->assertEquals('rejected', $application->fresh()->status);
        $this->assertEquals('draft', $this->profile->fresh()->status);
    }

    public function test_admin_can_request_revision(): void
    {
        $application = $this->buildApplication();

        $response = $this->actingAs($this->admin)
            ->post("/admin/applications/{$application->id}/revision");

        $response->assertSessionHas('success');
        $this->assertEquals('revision_requested', $application->fresh()->status);
        $this->assertEquals('draft', $this->profile->fresh()->status);
    }

    // === PAYMENT MANAGEMENT ===

    public function test_admin_can_view_payments_list(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/payments');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_payment(): void
    {
        $payment = \App\Models\Payment::create([
            'user_id' => $this->regularUser->id,
            'amount' => 1000,
            'currency' => 'gbp',
            'type' => 'setup_fee',
            'status' => 'completed',
            'stripe_session_id' => 'cs_test_xxx',
        ]);

        $response = $this->actingAs($this->admin)
            ->get("/admin/payments/{$payment->id}");

        $response->assertStatus(200);
    }

    // === UPDATE REQUEST MANAGEMENT ===

    private function buildUpdateRequest(string $status = 'pending'): UpdateRequest
    {
        return UpdateRequest::create([
            'user_id' => $this->regularUser->id,
            'profile_id' => $this->profile->id,
            'request_type' => 'minor_update',
            'description' => 'Test update request',
            'is_free_update' => true,
            'status' => $status,
        ]);
    }

    public function test_admin_can_view_update_requests_list(): void
    {
        $this->buildUpdateRequest();

        $response = $this->actingAs($this->admin)
            ->get('/admin/update-requests');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_update_request(): void
    {
        $updateRequest = $this->buildUpdateRequest();

        $response = $this->actingAs($this->admin)
            ->get("/admin/update-requests/{$updateRequest->id}");

        $response->assertStatus(200);
    }

    public function test_admin_can_mark_update_request_in_progress(): void
    {
        $updateRequest = $this->buildUpdateRequest('pending');

        $response = $this->actingAs($this->admin)
            ->post("/admin/update-requests/{$updateRequest->id}/in-progress");

        $response->assertSessionHas('success');
        $this->assertEquals('in_progress', $updateRequest->fresh()->status);
    }

    public function test_admin_can_mark_update_request_completed(): void
    {
        $updateRequest = $this->buildUpdateRequest('in_progress');

        $response = $this->actingAs($this->admin)
            ->post("/admin/update-requests/{$updateRequest->id}/completed");

        $response->assertSessionHas('success');
        $this->assertEquals('completed', $updateRequest->fresh()->status);
    }

    public function test_admin_can_reject_update_request(): void
    {
        $updateRequest = $this->buildUpdateRequest('pending');

        $response = $this->actingAs($this->admin)
            ->post("/admin/update-requests/{$updateRequest->id}/rejected");

        $response->assertSessionHas('success');
        $this->assertEquals('rejected', $updateRequest->fresh()->status);
    }

    // === NOTIFICATIONS ===

    public function test_admin_can_view_notifications(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/notifications');

        $response->assertStatus(200);
    }

    public function test_admin_can_mark_notification_as_read(): void
    {
        $notification = $this->admin->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\Notifications\NewApplicationNotification',
            'data' => ['message' => 'Test notification'],
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/notifications/{$notification->id}/read");

        $response->assertSessionHas('success');
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_admin_can_mark_all_notifications_as_read(): void
    {
        $this->admin->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\Notifications\NewApplicationNotification',
            'data' => ['message' => 'Test 1'],
        ]);

        $this->admin->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\Notifications\NewApplicationNotification',
            'data' => ['message' => 'Test 2'],
        ]);

        $response = $this->actingAs($this->admin)
            ->post('/admin/notifications/read-all');

        $response->assertSessionHas('success');
        $this->assertEquals(2, $this->admin->notifications()->whereNotNull('read_at')->count());
    }

    // === SETTINGS ===

    public function test_admin_can_view_settings(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/settings');

        $response->assertStatus(200);
    }

    public function test_admin_can_update_settings(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', [
                'site_name' => 'Updated NasHub',
                'site_tagline' => 'Updated Tagline',
                '_tab' => 'general',
            ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'general']));
        $this->assertEquals('Updated NasHub', Setting::get('site_name'));
    }

    public function test_admin_can_update_stripe_settings(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', [
                'stripe_key' => 'pk_test_updated',
                'stripe_secret' => 'sk_test_updated',
                '_tab' => 'payment',
            ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'payment']));
        $this->assertEquals('pk_test_updated', Setting::get('stripe_key'));
    }

    public function test_admin_can_update_social_settings(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', [
                'social_facebook' => 'https://facebook.com/nashub',
                'social_twitter' => 'https://twitter.com/nashub',
                '_tab' => 'social',
            ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'social']));
        $this->assertEquals('https://facebook.com/nashub', Setting::get('social_facebook'));
    }

    public function test_admin_can_update_email_settings(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', [
                'mail_from_name' => 'NasHub Support',
                'mail_from_address' => 'support@nashub.uk',
                '_tab' => 'email',
            ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'email']));
        $this->assertEquals('NasHub Support', Setting::get('mail_from_name'));
    }

    // === SEO MANAGEMENT ===

    public function test_admin_can_view_seo_index(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/seo');

        $response->assertStatus(200);
    }

    public function test_admin_can_edit_seo_for_page(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/seo/home');

        $response->assertStatus(200);
    }

    public function test_admin_can_update_seo_settings(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/seo/home', [
                'title' => 'Home Page - NasHub',
                'description' => 'Best portfolio builder',
                'active' => '1',
            ]);

        $response->assertSessionHas('success');
        $seo = SeoSetting::forPage('home');
        $this->assertNotNull($seo);
        $this->assertEquals('Home Page - NasHub', $seo->title);
    }

    public function test_admin_seo_edit_invalid_page_returns_404(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/seo/nonexistent');

        $response->assertStatus(404);
    }

    // === BLOG MANAGEMENT ===

    public function test_admin_can_view_blog_posts(): void
    {
        $post = BlogPost::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get('/admin/blog');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_blog_create_form(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/blog/create');

        $response->assertStatus(200);
    }

    public function test_admin_can_create_blog_post(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/blog', [
                'title' => 'New Blog Post',
                'content' => 'This is the content of the blog post.',
                'status' => 'published',
            ]);

        $response->assertRedirect(route('admin.blog.index'));
        $this->assertDatabaseHas('blog_posts', [
            'title' => 'New Blog Post',
            'slug' => 'new-blog-post',
            'status' => 'published',
        ]);
    }

    public function test_admin_can_edit_blog_post(): void
    {
        $post = BlogPost::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get("/admin/blog/{$post->id}/edit");

        $response->assertStatus(200);
    }

    public function test_admin_can_update_blog_post(): void
    {
        $post = BlogPost::factory()->create();

        $response = $this->actingAs($this->admin)
            ->put("/admin/blog/{$post->id}", [
                'title' => 'Updated Title',
                'content' => 'Updated content',
                'status' => 'published',
            ]);

        $response->assertRedirect(route('admin.blog.index'));
        $this->assertDatabaseHas('blog_posts', [
            'id' => $post->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_admin_can_delete_blog_post(): void
    {
        $post = BlogPost::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete("/admin/blog/{$post->id}");

        $this->assertDatabaseMissing('blog_posts', ['id' => $post->id]);
    }

    public function test_admin_can_view_blog_comments(): void
    {
        $post = BlogPost::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get("/admin/blog/{$post->id}/comments");

        $response->assertStatus(200);
    }

    public function test_admin_can_approve_blog_comment(): void
    {
        $post = BlogPost::factory()->create();
        $comment = BlogComment::create([
            'user_id' => $this->regularUser->id,
            'blog_post_id' => $post->id,
            'content' => 'Pending comment',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/blog/{$post->id}/comments/{$comment->id}/approve");

        $this->assertEquals('approved', $comment->fresh()->status);
    }

    public function test_admin_can_reject_blog_comment(): void
    {
        $post = BlogPost::factory()->create();
        $comment = BlogComment::create([
            'user_id' => $this->regularUser->id,
            'blog_post_id' => $post->id,
            'content' => 'Approved comment',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/blog/{$post->id}/comments/{$comment->id}/reject");

        $this->assertEquals('pending', $comment->fresh()->status);
    }

    public function test_admin_can_delete_blog_comment(): void
    {
        $post = BlogPost::factory()->create();
        $comment = BlogComment::create([
            'user_id' => $this->regularUser->id,
            'blog_post_id' => $post->id,
            'content' => 'Delete me',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->delete("/admin/blog/{$post->id}/comments/{$comment->id}");

        $this->assertDatabaseMissing('blog_comments', ['id' => $comment->id]);
    }

    // === TESTIMONIAL MANAGEMENT ===

    public function test_admin_can_view_testimonials(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/testimonials');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_testimonial_create_form(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/testimonials/create');

        $response->assertStatus(200);
    }

    public function test_admin_can_create_testimonial(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/testimonials', [
                'author_name' => 'John Doe',
                'content' => 'Great service!',
            ]);

        $response->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseHas('testimonials', [
            'author_name' => 'John Doe',
            'approved' => 0,
        ]);
    }

    public function test_admin_can_edit_testimonial(): void
    {
        $testimonial = Testimonial::create([
            'author_name' => 'Jane Doe',
            'content' => 'Amazing!',
            'approved' => false,
        ]);

        $response = $this->actingAs($this->admin)
            ->get("/admin/testimonials/{$testimonial->id}/edit");

        $response->assertStatus(200);
    }

    public function test_admin_can_update_and_approve_testimonial(): void
    {
        $testimonial = Testimonial::create([
            'author_name' => 'Jane Doe',
            'content' => 'Amazing!',
            'approved' => false,
        ]);

        $response = $this->actingAs($this->admin)
            ->put("/admin/testimonials/{$testimonial->id}", [
                'author_name' => 'Jane Updated',
                'content' => 'Updated!',
                'approved' => '1',
            ]);

        $response->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseHas('testimonials', [
            'id' => $testimonial->id,
            'author_name' => 'Jane Updated',
            'approved' => 1,
        ]);
    }

    public function test_admin_can_delete_testimonial(): void
    {
        $testimonial = Testimonial::create([
            'author_name' => 'Delete Me',
            'content' => 'Bye',
            'approved' => false,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete("/admin/testimonials/{$testimonial->id}");

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
    }

    // === CONTACT SUBMISSION MANAGEMENT ===

    public function test_admin_can_view_contact_submissions(): void
    {
        ContactSubmission::create([
            'name' => 'Contact User',
            'email' => 'contact@test.com',
            'subject' => 'Test Subject',
            'message' => 'Test message',
        ]);

        $response = $this->actingAs($this->admin)
            ->get('/admin/contact-submissions');

        $response->assertStatus(200);
    }

    public function test_admin_can_view_contact_submission(): void
    {
        $submission = ContactSubmission::create([
            'name' => 'Contact User',
            'email' => 'contact@test.com',
            'subject' => 'Test Subject',
            'message' => 'Test message',
        ]);

        $response = $this->actingAs($this->admin)
            ->get("/admin/contact-submissions/{$submission->id}");

        $response->assertStatus(200);
        $this->assertNotNull($submission->fresh()->read_at);
    }

    public function test_admin_can_reply_to_contact_submission(): void
    {
        Mail::fake();

        $submission = ContactSubmission::create([
            'name' => 'Contact User',
            'email' => 'contact@test.com',
            'subject' => 'Test Subject',
            'message' => 'Test message',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/contact-submissions/{$submission->id}/reply", [
                'reply_message' => 'Thank you for your message!',
            ]);

        $response->assertRedirect(route('admin.contact-submissions.index'));
        $this->assertNotNull($submission->fresh()->replied_at);
        $this->assertEquals('Thank you for your message!', $submission->fresh()->reply_message);

        Mail::assertQueued(\App\Mail\ContactReply::class);
    }

    // === BLOG UPLOAD IMAGE ===

    public function test_admin_can_upload_blog_image(): void
    {
        $file = UploadedFile::fake()->image('blog-image.jpg');

        $response = $this->actingAs($this->admin)
            ->post('/admin/blog/upload-image', [
                'image' => $file,
            ]);

        $response->assertJsonStructure(['url']);
    }

    // === DASHBOARD STATS ===

    public function test_admin_dashboard_shows_stats(): void
    {
        User::factory()->create(['email_verified_at' => now()]);
        User::factory()->count(3)->create(['email_verified_at' => now()]);

        $this->buildApplication();
        $this->buildUpdateRequest();

        $response = $this->actingAs($this->admin)
            ->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    // === ADMIN USER TOGGLE STATUS ===

    public function test_admin_can_toggle_other_admin_status(): void
    {
        $otherAdmin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        Profile::create([
            'user_id' => $otherAdmin->id,
            'full_name' => 'Other Admin',
            'profession' => 'Admin',
            'slug' => 'other-admin',
            'status' => 'live',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/admins/{$otherAdmin->id}/toggle-status");

        $response->assertSessionHas('success');
    }

    public function test_admin_cannot_toggle_own_status(): void
    {
        Profile::create([
            'user_id' => $this->admin->id,
            'full_name' => 'Main Admin',
            'profession' => 'Admin',
            'slug' => 'main-admin',
            'status' => 'live',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/admins/{$this->admin->id}/toggle-status");

        $this->assertEquals('live', $this->admin->profile->fresh()->status);
    }

    // === ADMIN CREATE PROFILE ===

    public function test_admin_can_create_profile_for_user(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/profiles', [
                'user_id' => $this->regularUser->id,
                'full_name' => 'Admin Created Profile',
                'profession' => 'Some Profession',
                'status' => 'draft',
            ]);

        $response->assertRedirect(route('admin.profiles.edit', 'admin-created-profile'));
        $this->assertDatabaseHas('profiles', [
            'full_name' => 'Admin Created Profile',
            'slug' => 'admin-created-profile',
        ]);
    }

    // === SEO UPDATE WITH ALL FIELDS ===

    public function test_admin_can_update_full_seo_settings(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/seo/pricing', [
                'title' => 'Pricing - NasHub',
                'description' => 'See our pricing plans',
                'keywords' => 'pricing, plans, portfolio',
                'og_title' => 'NasHub Pricing',
                'og_description' => 'Check out pricing',
                'canonical_url' => 'https://nashub.uk/pricing',
                'robots' => 'index,follow',
                'active' => '1',
            ]);

        $response->assertSessionHas('success');
        $seo = SeoSetting::forPage('pricing');
        $this->assertEquals('Pricing - NasHub', $seo->title);
        $this->assertEquals('index,follow', $seo->robots);
    }
}

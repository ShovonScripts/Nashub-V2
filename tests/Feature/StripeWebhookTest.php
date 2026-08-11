<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StripeWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('stripe_webhook_secret', null);
        config(['cashier.secret' => 'sk_test_dummy']);
    }

    public function test_webhook_returns_500_when_secret_not_configured(): void
    {
        $response = $this->postJson('/stripe/webhook', []);

        $response->assertStatus(500);
        $response->assertJson(['error' => 'Webhook secret not configured']);
    }

    public function test_webhook_returns_401_with_invalid_signature(): void
    {
        Setting::set('stripe_webhook_secret', 'whsec_test_secret');

        $response = $this->postJson('/stripe/webhook', ['dummy' => true], [
            'Stripe-Signature' => 'invalid_signature',
        ]);

        $response->assertStatus(401);
    }

    public function test_webhook_csrf_exemption(): void
    {
        $response = $this->post('/stripe/webhook', []);

        $this->assertNotEquals(419, $response->getStatusCode());
    }
}

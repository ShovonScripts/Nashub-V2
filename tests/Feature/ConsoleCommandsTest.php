<?php

namespace Tests\Feature;

use Tests\TestCase;

class ConsoleCommandsTest extends TestCase
{
    public function test_database_backup_command_registered(): void
    {
        $this->assertTrue(
            array_key_exists('app:database-backup', \Artisan::all())
        );
    }

    public function test_send_renewal_reminders_command_registered(): void
    {
        $this->assertTrue(
            array_key_exists('app:send-renewal-reminders', \Artisan::all())
        );
    }

    public function test_send_monthly_digest_command_registered(): void
    {
        $this->assertTrue(
            array_key_exists('app:send-monthly-digest', \Artisan::all())
        );
    }

    public function test_sync_addon_stripe_prices_command_registered(): void
    {
        $this->assertTrue(
            array_key_exists('addons:sync-stripe', \Artisan::all())
        );
    }

    public function test_set_webhook_secret_command_registered(): void
    {
        $this->assertTrue(
            array_key_exists('nashub:set-webhook-secret', \Artisan::all())
        );
    }
}

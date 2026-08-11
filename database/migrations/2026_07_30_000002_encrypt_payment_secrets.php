<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $keys = ['stripe_webhook_secret', 'paypal_secret'];

    public function up(): void
    {
        foreach ($this->keys as $key) {
            $row = DB::table('settings')->where('key', $key)->first();
            if (!$row || !$row->value) {
                continue;
            }

            try {
                Crypt::decryptString($row->value);
            } catch (\Exception $e) {
                DB::table('settings')
                    ->where('key', $key)
                    ->update(['value' => Crypt::encryptString($row->value)]);
            }
        }

        Cache::forget(Setting::CACHE_KEY_ALL);
    }

    public function down(): void
    {
        foreach ($this->keys as $key) {
            $row = DB::table('settings')->where('key', $key)->first();
            if (!$row || !$row->value) {
                continue;
            }

            try {
                $plain = Crypt::decryptString($row->value);
                DB::table('settings')
                    ->where('key', $key)
                    ->update(['value' => $plain]);
            } catch (\Exception $e) {
                // Already plaintext, skip
            }
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

return new class extends Migration
{
    public function up(): void
    {
        Setting::set('support_telegram', '+447449728800');
        Setting::set('support_whatsapp', '');
        Setting::set('support_platform', 'telegram');
    }

    public function down(): void
    {
        Setting::where('key', 'support_telegram')->delete();
        Setting::where('key', 'support_whatsapp')->delete();
        Setting::where('key', 'support_platform')->delete();
    }
};

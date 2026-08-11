<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('update_requests', function (Blueprint $table) {
            $table->boolean('is_free_update')->default(false)->after('status');
            $table->string('billing_period')->nullable()->after('is_free_update');
        });
    }

    public function down(): void
    {
        Schema::table('update_requests', function (Blueprint $table) {
            $table->dropColumn(['is_free_update', 'billing_period']);
        });
    }
};

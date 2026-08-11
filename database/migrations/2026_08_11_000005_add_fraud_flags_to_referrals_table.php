<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('referrals', function (Blueprint $table) {
            $table->boolean('is_fraud')->default(false)->after('status');
            $table->string('fraud_reason', 500)->nullable()->after('is_fraud');
            $table->timestamp('flagged_at')->nullable()->after('fraud_reason');
        });
    }

    public function down(): void
    {
        Schema::table('referrals', function (Blueprint $table) {
            $table->dropColumn(['is_fraud', 'fraud_reason', 'flagged_at']);
        });
    }
};

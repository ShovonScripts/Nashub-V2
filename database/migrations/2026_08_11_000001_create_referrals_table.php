<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('referral_code', 50);
            $table->string('status', 50)->default('pending_verification');
            $table->unsignedInteger('reward_amount')->nullable();
            $table->timestamp('hold_until')->nullable();
            $table->timestamp('finalized_at')->nullable();
            $table->string('registration_ip', 45)->nullable();
            $table->string('registration_user_agent', 255)->nullable();
            $table->timestamps();

            $table->index('referrer_user_id');
            $table->index('referred_user_id');
            $table->index(['status', 'hold_until']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
    }
};

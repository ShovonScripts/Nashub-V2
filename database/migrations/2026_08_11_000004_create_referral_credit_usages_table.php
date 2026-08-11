<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_credit_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credit_id')->constrained('referral_credits')->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('amount');
            $table->string('type', 50)->nullable()->default('checkout');
            $table->string('status', 50)->default('pending');
            $table->timestamps();

            $table->index('credit_id');
            $table->index(['payment_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_credit_usages');
    }
};

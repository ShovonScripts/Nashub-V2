<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupon_domain_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coupon_id')->constrained()->cascadeOnDelete();
            $table->string('domain_type', 50);
            $table->unique(['coupon_id', 'domain_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_domain_types');
    }
};

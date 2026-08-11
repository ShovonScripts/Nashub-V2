<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_token_replies', function (Blueprint $table) {

            $table->id();

            $table->foreignId('support_token_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('sender_type', [
                'user',
                'admin'
            ]);

            $table->unsignedBigInteger('sender_id');

            $table->longText('message');

            $table->string('attachment_path')->nullable();

            $table->timestamps();
            $table->softDeletes();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_token_replies');
    }
};
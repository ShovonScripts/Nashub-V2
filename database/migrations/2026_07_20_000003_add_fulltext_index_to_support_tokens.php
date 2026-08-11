<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('support_tokens', function (Blueprint $table) {
            $table->fullText(['token_number', 'subject']);
        });
    }

    public function down(): void
    {
        Schema::table('support_tokens', function (Blueprint $table) {
            $table->dropFullText(['token_number', 'subject']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // Already handled by 2026_07_15_000002_fix_foreign_keys_and_indexes for SQLite.
            if (!Schema::hasIndex('support_tokens', 'ft_support_search')) {
                Schema::table('support_tokens', function (Blueprint $table) {
                    $table->index(['token_number', 'subject'], 'ft_support_search');
                });
            }

            return;
        }

        if (!Schema::hasIndex('support_tokens', 'ft_support_search') && !Schema::hasIndex('support_tokens', 'support_tokens_token_number_subject_fulltext')) {
            Schema::table('support_tokens', function (Blueprint $table) {
                $table->fullText(['token_number', 'subject']);
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('support_tokens', function (Blueprint $table) {
                $table->dropIndex('ft_support_search');
            });

            return;
        }

        Schema::table('support_tokens', function (Blueprint $table) {
            $table->dropFullText(['token_number', 'subject']);
        });
    }
};

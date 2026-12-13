<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'build_status')) {
                $table->string('build_status')->nullable()->after('admin_notes');
            }
            if (!Schema::hasColumn('applications', 'build_started_at')) {
                $table->timestamp('build_started_at')->nullable()->after('build_status');
            }
            if (!Schema::hasColumn('applications', 'build_completed_at')) {
                $table->timestamp('build_completed_at')->nullable()->after('build_started_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            foreach (['build_status', 'build_started_at', 'build_completed_at'] as $column) {
                if (Schema::hasColumn('applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('build_status')->nullable()->after('admin_notes');
            $table->timestamp('build_started_at')->nullable()->after('build_status');
            $table->timestamp('build_completed_at')->nullable()->after('build_started_at');
        });
    }

    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['build_status', 'build_started_at', 'build_completed_at']);
        });
    }
};

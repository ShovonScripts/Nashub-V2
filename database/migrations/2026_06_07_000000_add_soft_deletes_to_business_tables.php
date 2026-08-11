<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('update_requests', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('testimonials', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('update_requests', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
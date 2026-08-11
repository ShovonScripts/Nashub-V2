<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->index('author_id');
        });
        Schema::table('applications', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('profile_id');
            $table->index(['user_id', 'status']);
        });
        Schema::table('profile_sections', function (Blueprint $table) {
            $table->index('order');
        });
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->index('read_at');
            $table->index('email');
        });
        Schema::table('update_requests', function (Blueprint $table) {
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropIndex(['author_id']);
        });
        Schema::table('applications', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['profile_id']);
            $table->dropIndex(['user_id_status']);
        });
        Schema::table('profile_sections', function (Blueprint $table) {
            $table->dropIndex(['order']);
        });
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->dropIndex(['read_at']);
            $table->dropIndex(['email']);
        });
        Schema::table('update_requests', function (Blueprint $table) {
            $table->dropIndex(['user_id_status']);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->index('user_id', 'media_user_id_idx');
            $table->index('profile_id', 'media_profile_id_idx');
        });

        Schema::table('profile_sections', function (Blueprint $table) {
            $table->index('profile_id', 'profile_sections_profile_id_idx');
        });

        Schema::table('update_requests', function (Blueprint $table) {
            $table->index('profile_id', 'update_requests_profile_id_idx');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->index('user_id', 'testimonials_user_id_idx');
        });

        Schema::table('blog_comments', function (Blueprint $table) {
            $table->index('blog_post_id', 'blog_comments_blog_post_id_idx');
            $table->index('user_id', 'blog_comments_user_id_idx');
        });

        Schema::table('support_tokens', function (Blueprint $table) {
            $table->index('user_id', 'support_tokens_user_id_idx');
        });

        Schema::table('support_token_replies', function (Blueprint $table) {
            $table->index('support_token_id', 'support_token_replies_token_id_idx');
            $table->index('sender_id', 'support_token_replies_sender_id_idx');
        });

        Schema::table('addon_user', function (Blueprint $table) {
            $table->index('payment_id', 'addon_user_payment_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropIndex('media_user_id_idx');
            $table->dropIndex('media_profile_id_idx');
        });

        Schema::table('profile_sections', function (Blueprint $table) {
            $table->dropIndex('profile_sections_profile_id_idx');
        });

        Schema::table('update_requests', function (Blueprint $table) {
            $table->dropIndex('update_requests_profile_id_idx');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropIndex('testimonials_user_id_idx');
        });

        Schema::table('blog_comments', function (Blueprint $table) {
            $table->dropIndex('blog_comments_blog_post_id_idx');
            $table->dropIndex('blog_comments_user_id_idx');
        });

        Schema::table('support_tokens', function (Blueprint $table) {
            $table->dropIndex('support_tokens_user_id_idx');
        });

        Schema::table('support_token_replies', function (Blueprint $table) {
            $table->dropIndex('support_token_replies_token_id_idx');
            $table->dropIndex('support_token_replies_sender_id_idx');
        });

        Schema::table('addon_user', function (Blueprint $table) {
            $table->dropIndex('addon_user_payment_id_idx');
        });
    }
};

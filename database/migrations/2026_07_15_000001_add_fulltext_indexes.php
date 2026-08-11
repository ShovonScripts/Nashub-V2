<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('blog_posts', function ($table) {
                $table->index(['title', 'content', 'excerpt'], 'ft_blog_search');
            });
            Schema::table('profiles', function ($table) {
                $table->index(['full_name', 'profession', 'bio', 'location'], 'ft_profile_search');
            });
            return;
        }

        DB::statement('ALTER TABLE blog_posts ADD FULLTEXT INDEX ft_blog_search (title, content, excerpt)');
        DB::statement('ALTER TABLE profiles ADD FULLTEXT INDEX ft_profile_search (full_name, profession, bio, location)');
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('blog_posts', function ($table) {
                $table->dropIndex('ft_blog_search');
            });
            Schema::table('profiles', function ($table) {
                $table->dropIndex('ft_profile_search');
            });
            return;
        }

        DB::statement('ALTER TABLE blog_posts DROP INDEX ft_blog_search');
        DB::statement('ALTER TABLE profiles DROP INDEX ft_profile_search');
    }
};

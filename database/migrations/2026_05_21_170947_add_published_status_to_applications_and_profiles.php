<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('applications', function (Blueprint $table) {
                $table->string('status_temp')->nullable();
            });
            DB::table('applications')->update(['status_temp' => DB::raw('status')]);
            Schema::table('applications', function (Blueprint $table) {
                $table->dropColumn('status');
            });
            Schema::table('applications', function (Blueprint $table) {
                $table->enum('status', ['submitted', 'under_review', 'approved', 'rejected', 'revision_requested', 'published'])->default('submitted')->after('profile_id');
            });
            DB::table('applications')->update(['status' => DB::raw('status_temp')]);
            Schema::table('applications', function (Blueprint $table) {
                $table->dropColumn('status_temp');
            });

            Schema::table('profiles', function (Blueprint $table) {
                $table->string('status_temp')->nullable();
            });
            DB::table('profiles')->update(['status_temp' => DB::raw('status')]);
            Schema::table('profiles', function (Blueprint $table) {
                $table->dropColumn('status');
            });
            Schema::table('profiles', function (Blueprint $table) {
                $table->enum('status', ['draft', 'pending_review', 'approved', 'live', 'suspended', 'published'])->default('draft')->after('profession');
            });
            DB::table('profiles')->update(['status' => DB::raw('status_temp')]);
            Schema::table('profiles', function (Blueprint $table) {
                $table->dropColumn('status_temp');
            });
        } else {
            DB::statement("ALTER TABLE ".DB::getTablePrefix()."applications MODIFY COLUMN status ENUM('submitted', 'under_review', 'approved', 'rejected', 'revision_requested', 'published') DEFAULT 'submitted'");
            DB::statement("ALTER TABLE ".DB::getTablePrefix()."profiles MODIFY COLUMN status ENUM('draft', 'pending_review', 'approved', 'live', 'suspended', 'published') DEFAULT 'draft'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('applications', function (Blueprint $table) {
                $table->string('status_temp')->nullable();
            });
            DB::table('applications')->where('status', 'published')->update(['status_temp' => 'approved']);
            DB::table('applications')->whereIn('status', ['submitted', 'under_review', 'approved', 'rejected', 'revision_requested'])->update(['status_temp' => DB::raw('status')]);
            Schema::table('applications', function (Blueprint $table) {
                $table->dropColumn('status');
            });
            Schema::table('applications', function (Blueprint $table) {
                $table->enum('status', ['submitted', 'under_review', 'approved', 'rejected', 'revision_requested'])->default('submitted')->after('profile_id');
            });
            DB::table('applications')->update(['status' => DB::raw('status_temp')]);
            Schema::table('applications', function (Blueprint $table) {
                $table->dropColumn('status_temp');
            });

            Schema::table('profiles', function (Blueprint $table) {
                $table->string('status_temp')->nullable();
            });
            DB::table('profiles')->where('status', 'published')->update(['status_temp' => 'live']);
            DB::table('profiles')->whereIn('status', ['draft', 'pending_review', 'approved', 'live', 'suspended'])->update(['status_temp' => DB::raw('status')]);
            Schema::table('profiles', function (Blueprint $table) {
                $table->dropColumn('status');
            });
            Schema::table('profiles', function (Blueprint $table) {
                $table->enum('status', ['draft', 'pending_review', 'approved', 'live', 'suspended'])->default('draft')->after('profession');
            });
            DB::table('profiles')->update(['status' => DB::raw('status_temp')]);
            Schema::table('profiles', function (Blueprint $table) {
                $table->dropColumn('status_temp');
            });
        } else {
            DB::statement("ALTER TABLE ".DB::getTablePrefix()."applications MODIFY COLUMN status ENUM('submitted', 'under_review', 'approved', 'rejected', 'revision_requested') DEFAULT 'submitted'");
            DB::statement("ALTER TABLE ".DB::getTablePrefix()."profiles MODIFY COLUMN status ENUM('draft', 'pending_review', 'approved', 'live', 'suspended') DEFAULT 'draft'");
        }
    }
};

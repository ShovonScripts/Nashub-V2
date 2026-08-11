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
            Schema::table('media', function (Blueprint $table) {
                $table->bigInteger('size_temp')->nullable();
            });
            DB::table('media')->update(['size_temp' => DB::raw('size')]);
            Schema::table('media', function (Blueprint $table) {
                $table->dropColumn('size');
            });
            Schema::table('media', function (Blueprint $table) {
                $table->bigInteger('size')->after('mime_type');
            });
            DB::table('media')->update(['size' => DB::raw('size_temp')]);
            Schema::table('media', function (Blueprint $table) {
                $table->dropColumn('size_temp');
            });
        } else {
            DB::statement('ALTER TABLE media MODIFY COLUMN size BIGINT NOT NULL');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('media', function (Blueprint $table) {
                $table->integer('size_temp')->nullable();
            });
            DB::table('media')->update(['size_temp' => DB::raw('size')]);
            Schema::table('media', function (Blueprint $table) {
                $table->dropColumn('size');
            });
            Schema::table('media', function (Blueprint $table) {
                $table->integer('size')->after('mime_type');
            });
            DB::table('media')->update(['size' => DB::raw('size_temp')]);
            Schema::table('media', function (Blueprint $table) {
                $table->dropColumn('size_temp');
            });
        } else {
            DB::statement('ALTER TABLE media MODIFY COLUMN size INT NOT NULL');
        }
    }
};

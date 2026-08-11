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
            Schema::table('update_requests', function (Blueprint $table) {
                $table->string('request_type_temp')->nullable();
            });

            DB::table('update_requests')->update(['request_type_temp' => DB::raw('request_type')]);

            Schema::table('update_requests', function (Blueprint $table) {
                $table->dropColumn('request_type');
            });

            Schema::table('update_requests', function (Blueprint $table) {
                $table->enum('request_type', ['minor_update', 'major_update', 'update'])->default('minor_update')->after('profile_id');
            });

            DB::table('update_requests')->update(['request_type' => DB::raw('request_type_temp')]);

            Schema::table('update_requests', function (Blueprint $table) {
                $table->dropColumn('request_type_temp');
            });
        } else {
            DB::statement("ALTER TABLE update_requests MODIFY COLUMN request_type ENUM('minor_update', 'major_update', 'update')");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('update_requests', function (Blueprint $table) {
                $table->string('request_type_temp')->nullable();
            });

            DB::table('update_requests')->where('request_type', 'update')->update(['request_type_temp' => 'minor_update']);
            DB::table('update_requests')->whereIn('request_type', ['minor_update', 'major_update'])->update(['request_type_temp' => DB::raw('request_type')]);

            Schema::table('update_requests', function (Blueprint $table) {
                $table->dropColumn('request_type');
            });

            Schema::table('update_requests', function (Blueprint $table) {
                $table->enum('request_type', ['minor_update', 'major_update'])->default('minor_update')->after('profile_id');
            });

            DB::table('update_requests')->update(['request_type' => DB::raw('request_type_temp')]);

            Schema::table('update_requests', function (Blueprint $table) {
                $table->dropColumn('request_type_temp');
            });
        } else {
            DB::statement("ALTER TABLE update_requests MODIFY COLUMN request_type ENUM('minor_update', 'major_update')");
        }
    }
};

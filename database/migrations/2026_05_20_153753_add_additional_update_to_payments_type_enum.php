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
            Schema::table('payments', function (Blueprint $table) {
                $table->string('type_temp')->nullable();
            });

            DB::table('payments')->update(['type_temp' => DB::raw('type')]);

            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('type');
            });

            Schema::table('payments', function (Blueprint $table) {
                $table->enum('type', ['setup_fee', 'monthly_renewal', 'major_update', 'additional_update'])->default('setup_fee')->after('amount');
            });

            DB::table('payments')->update(['type' => DB::raw('type_temp')]);

            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('type_temp');
            });
        } else {
            DB::statement("ALTER TABLE payments MODIFY COLUMN type ENUM('setup_fee', 'monthly_renewal', 'major_update', 'additional_update')");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('type_temp')->nullable();
            });

            DB::table('payments')->whereNotIn('type', ['setup_fee', 'monthly_renewal', 'major_update'])->update(['type_temp' => 'setup_fee']);
            DB::table('payments')->whereIn('type', ['setup_fee', 'monthly_renewal', 'major_update'])->update(['type_temp' => DB::raw('type')]);

            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('type');
            });

            Schema::table('payments', function (Blueprint $table) {
                $table->enum('type', ['setup_fee', 'monthly_renewal', 'major_update'])->default('setup_fee')->after('amount');
            });

            DB::table('payments')->update(['type' => DB::raw('type_temp')]);

            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('type_temp');
            });
        } else {
            DB::statement("ALTER TABLE payments MODIFY COLUMN type ENUM('setup_fee', 'monthly_renewal', 'major_update')");
        }
    }
};

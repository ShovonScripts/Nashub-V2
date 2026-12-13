<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE payments MODIFY COLUMN type VARCHAR(50) NOT NULL");
        }

        DB::table('payments')->where('type', 'monthly_renewal')->update(['type' => 'maintenance']);

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE payments MODIFY COLUMN type ENUM('setup_fee', 'maintenance', 'major_update', 'additional_update', 'addon_purchase') NOT NULL");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE payments MODIFY COLUMN type VARCHAR(50) NOT NULL");
        }

        DB::table('payments')->where('type', 'maintenance')->update(['type' => 'monthly_renewal']);

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE payments MODIFY COLUMN type ENUM('setup_fee', 'monthly_renewal', 'major_update', 'additional_update', 'addon_purchase') NOT NULL");
        }
    }
};

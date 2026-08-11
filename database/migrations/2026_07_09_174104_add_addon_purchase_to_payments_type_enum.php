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
            return;
        }

        DB::statement("ALTER TABLE payments MODIFY COLUMN type ENUM('setup_fee', 'monthly_renewal', 'major_update', 'additional_update', 'addon_purchase') NOT NULL DEFAULT 'setup_fee'");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE payments MODIFY COLUMN type ENUM('setup_fee', 'monthly_renewal', 'major_update', 'additional_update') NOT NULL DEFAULT 'setup_fee'");
    }
};
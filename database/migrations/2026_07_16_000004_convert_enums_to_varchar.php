<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->sqlite();
        } else {
            $this->mysql();
        }
    }

    private function sqlite(): void
    {
        // SQLite already uses VARCHAR (string) for all columns since it does not support ENUM.
        // No conversion needed.
    }

    private function mysql(): void
    {
        DB::statement("ALTER TABLE payments MODIFY COLUMN type VARCHAR(50) NOT NULL DEFAULT 'setup_fee'");
        DB::statement("ALTER TABLE applications MODIFY COLUMN status VARCHAR(30) NOT NULL DEFAULT 'submitted'");
        DB::statement("ALTER TABLE profiles MODIFY COLUMN status VARCHAR(30) NOT NULL DEFAULT 'draft'");
        DB::statement("ALTER TABLE update_requests MODIFY COLUMN request_type VARCHAR(30) NOT NULL DEFAULT 'minor_update'");
        DB::statement("ALTER TABLE update_requests MODIFY COLUMN status VARCHAR(30) NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // No-op: SQLite down migration would be overly complex for ENUM restoration
            return;
        }

        DB::statement("ALTER TABLE payments MODIFY COLUMN type ENUM('setup_fee', 'monthly_renewal', 'major_update', 'additional_update', 'addon_purchase') NOT NULL DEFAULT 'setup_fee'");
        DB::statement("ALTER TABLE applications MODIFY COLUMN status ENUM('submitted', 'under_review', 'approved', 'rejected', 'revision_requested', 'published') NOT NULL DEFAULT 'submitted'");
        DB::statement("ALTER TABLE profiles MODIFY COLUMN status ENUM('draft', 'pending_review', 'approved', 'live', 'suspended', 'published') NOT NULL DEFAULT 'draft'");
        DB::statement("ALTER TABLE update_requests MODIFY COLUMN request_type ENUM('minor_update', 'major_update', 'update') NOT NULL DEFAULT 'minor_update'");
        DB::statement("ALTER TABLE update_requests MODIFY COLUMN status ENUM('pending', 'in_progress', 'completed', 'rejected', 'approved') NOT NULL DEFAULT 'pending'");
    }
};

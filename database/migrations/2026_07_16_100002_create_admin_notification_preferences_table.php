<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete()->unique();
            $table->boolean('new_user_registered')->default(true);
            $table->boolean('new_application_submitted')->default(true);
            $table->boolean('new_payment_received')->default(true);
            $table->boolean('new_contact_submission')->default(true);
            $table->boolean('new_support_ticket')->default(true);
            $table->boolean('new_update_request')->default(true);
            $table->boolean('profile_pending_review')->default(true);
            $table->boolean('system_alert')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notification_preferences');
    }
};

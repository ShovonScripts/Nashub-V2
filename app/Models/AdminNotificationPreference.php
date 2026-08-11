<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $admin_id
 * @property bool $new_user_registered
 * @property bool $new_application_submitted
 * @property bool $new_payment_received
 * @property bool $new_contact_submission
 * @property bool $new_support_ticket
 * @property bool $new_update_request
 * @property bool $profile_pending_review
 * @property bool $system_alert
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $admin
 */
class AdminNotificationPreference extends Model
{
    protected $fillable = [
        'admin_id',
        'new_user_registered',
        'new_application_submitted',
        'new_payment_received',
        'new_contact_submission',
        'new_support_ticket',
        'new_update_request',
        'profile_pending_review',
        'system_alert',
    ];

    protected $casts = [
        'new_user_registered' => 'boolean',
        'new_application_submitted' => 'boolean',
        'new_payment_received' => 'boolean',
        'new_contact_submission' => 'boolean',
        'new_support_ticket' => 'boolean',
        'new_update_request' => 'boolean',
        'profile_pending_review' => 'boolean',
        'system_alert' => 'boolean',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotificationPreference;
use Illuminate\Http\Request;

class NotificationPreferenceController extends Controller
{
    public function index()
    {
        $prefs = AdminNotificationPreference::firstOrCreate(
            ['admin_id' => auth()->id()],
            []
        );

        return view('admin.notification-preferences', compact('prefs'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'new_user_registered' => 'boolean',
            'new_application_submitted' => 'boolean',
            'new_payment_received' => 'boolean',
            'new_contact_submission' => 'boolean',
            'new_support_ticket' => 'boolean',
            'new_update_request' => 'boolean',
            'profile_pending_review' => 'boolean',
            'system_alert' => 'boolean',
        ]);

        AdminNotificationPreference::updateOrCreate(
            ['admin_id' => auth()->id()],
            array_map(fn ($v) => $v ?? false, $data)
        );

        return redirect()->route('admin.notification-preferences.index')
            ->with('success', 'Notification preferences saved.');
    }
}

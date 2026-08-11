<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        return view('admin.announcement.index');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'text' => 'nullable|string|max:500',
            'enabled' => 'nullable|boolean',
        ]);

        Setting::set('announcement_text', $validated['text'] ?? '');
        Setting::set('announcement_enabled', $validated['enabled'] ?? false);

        return redirect()->route('admin.announcement.index')->with('success', 'Announcement bar updated successfully.');
    }
}

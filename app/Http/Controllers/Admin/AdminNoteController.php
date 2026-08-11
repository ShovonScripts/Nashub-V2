<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNote;
use Illuminate\Http\Request;

class AdminNoteController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'note' => 'required|string|max:5000',
            'notable_type' => 'required|string',
            'notable_id' => 'required|integer',
        ]);

        $note = AdminNote::create([
            'admin_id' => auth()->id(),
            'note' => $data['note'],
            'notable_type' => $data['notable_type'],
            'notable_id' => $data['notable_id'],
        ]);

        $note->load('admin');

        if ($request->wantsJson()) {
            return response()->json([
                'note' => [
                    'id' => $note->id,
                    'note' => $note->note,
                    'admin_name' => $note->admin->name,
                    'created_at' => $note->created_at->diffForHumans(),
                ]
            ]);
        }

        return back()->with('success', 'Note added.');
    }
}

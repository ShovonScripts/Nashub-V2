<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactReply;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactSubmissionController extends Controller
{
    public function index()
    {
        $submissions = ContactSubmission::latest()->paginate(20);
        return view('admin.contact-submissions.index', compact('submissions'));
    }

    public function show(ContactSubmission $submission)
    {
        $submission->markAsRead();
        return view('admin.contact-submissions.show', compact('submission'));
    }

    public function reply(Request $request, ContactSubmission $submission)
    {
        $validated = $request->validate([
            'reply_message' => 'required|string',
        ]);

        Mail::to($submission->email, $submission->name)
            ->send(new ContactReply($submission, $validated['reply_message'], auth()->user()->name));

        $submission->update([
            'reply_message' => $validated['reply_message'],
            'replied_at' => now(),
        ]);

        return redirect()->route('admin.contact-submissions.index')
            ->with('success', 'Reply sent successfully to ' . $submission->name);
    }
}

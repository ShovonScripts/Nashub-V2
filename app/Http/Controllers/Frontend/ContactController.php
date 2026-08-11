<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\ContactSubmission;
use App\Models\SeoSetting;

class ContactController extends Controller
{
    public function index()
    {
        $seoMeta = SeoSetting::forPage('contact');

        return view('frontend.contact', compact('seoMeta'));
    }

    public function store(ContactRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('attachment')) {
            $validated['attachment_path'] = $request->file('attachment')->store('contact-submissions', 'public');
        }

        ContactSubmission::create($validated);

        return back()->with('success', 'Thank you for your message. We will get back to you soon.');
    }
}

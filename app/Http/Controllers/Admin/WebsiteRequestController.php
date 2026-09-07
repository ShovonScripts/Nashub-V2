<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteRequest;
use Illuminate\Http\Request;

class WebsiteRequestController extends Controller
{
    public function index()
    {
        $query = WebsiteRequest::query();

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $websiteRequests = $query->latest()->paginate(20)->withQueryString();

        return view('admin.website-requests.index', compact('websiteRequests'));
    }

    public function show(WebsiteRequest $websiteRequest)
    {
        $websiteRequest->markAsRead();

        return view('admin.website-requests.show', ['request' => $websiteRequest]);
    }

    public function update(Request $request, WebsiteRequest $websiteRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,completed,closed',
            'notes' => 'nullable|string|max:10000',
        ]);

        $websiteRequest->update($validated);

        return back()->with('success', 'Website request updated successfully.');
    }

    public function destroy(WebsiteRequest $websiteRequest)
    {
        $websiteRequest->delete();

        return redirect()->route('admin.website-requests.index')
            ->with('success', 'Website request deleted successfully.');
    }
}

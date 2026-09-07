<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWebsiteRequestRequest;
use App\Models\WebsiteRequest;

class WebsiteRequestController extends Controller
{
    public function store(StoreWebsiteRequestRequest $request)
    {
        WebsiteRequest::create($request->validated());

        return back()->with('success', 'Thank you! Your website request has been submitted. We will get back to you soon.');
    }
}

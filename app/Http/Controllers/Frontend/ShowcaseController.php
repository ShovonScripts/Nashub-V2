<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\SeoSetting;

class ShowcaseController extends Controller
{
    public function index()
    {
        $profiles = Profile::with(['user', 'media'])
            ->where('status', 'live')
            ->latest()
            ->paginate(12);

        $seoMeta = SeoSetting::forPage('showcase');

        return view('frontend.showcase', compact('profiles', 'seoMeta'));
    }
}

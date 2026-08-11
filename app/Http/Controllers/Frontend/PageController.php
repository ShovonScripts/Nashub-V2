<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;

class PageController extends Controller
{
    public function terms()
    {
        $seoMeta = SeoSetting::forPage('terms');

        return view('frontend.terms', compact('seoMeta'));
    }

    public function privacy()
    {
        $seoMeta = SeoSetting::forPage('privacy');

        return view('frontend.privacy', compact('seoMeta'));
    }
}

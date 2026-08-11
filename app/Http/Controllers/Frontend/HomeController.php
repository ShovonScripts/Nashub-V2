<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\BlogPost;
use App\Models\Content;
use App\Models\Profile;
use App\Models\SeoSetting;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProfiles = Profile::with(['user', 'media'])
            ->where('status', 'live')
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();

        $testimonials = Testimonial::with('user')
            ->where('approved', true)
            ->latest()
            ->take(6)
            ->get();

        $blogPosts = BlogPost::with('author')
            ->published()
            ->latest('published_at')
            ->take(4)
            ->get();

        $addons = Addon::active()->sortable()->get();

        $brandingImages = json_decode(Content::get('home', 'branding_images', '[]'), true);

        $pricingBanners = json_decode(Content::get('home', 'pricing_banners', '[]'), true);

        $seoMeta = SeoSetting::forPage('home');

        return view('frontend.home', compact('featuredProfiles', 'testimonials', 'blogPosts', 'addons', 'brandingImages', 'pricingBanners', 'seoMeta'));
    }

    public function howItWorks()
    {
        $seoMeta = SeoSetting::forPage('how-it-works');

        return view('frontend.how-it-works', compact('seoMeta'));
    }
}

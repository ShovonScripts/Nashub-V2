<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\Content;
use App\Models\SeoSetting;

class PricingController extends Controller
{
    public function index()
    {
        $pricing = pricing();
        $deliveryDays = config('nashub.delivery_days');
        $addons = Addon::active()->sortable()->get();
        $pricingBanners = json_decode(Content::get('home', 'pricing_banners', '[]'), true);
        $seoMeta = SeoSetting::forPage('pricing');

        return view('frontend.pricing', compact('pricing', 'deliveryDays', 'addons', 'pricingBanners', 'seoMeta'));
    }
}

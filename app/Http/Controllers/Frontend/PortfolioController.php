<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Profile;

class PortfolioController extends Controller
{
    public function show($slug)
    {
        $profile = Profile::where('slug', $slug)
            ->where('status', 'live')
            ->with(['sections', 'media'])
            ->firstOrFail();

        $profile->increment('views');

        $avatar = $profile->media->where('file_type', 'avatar')->first();
        $socialLinks = $profile->sections
            ->where('section_type', 'social_links')
            ->flatMap(fn ($s) => collect($s->content)->pluck('url'))
            ->filter()
            ->values()
            ->toArray();

        $siteName = config('app.name');
        $pageTitle = $profile->full_name . ' - Portfolio | ' . $siteName;
        $description = $profile->profession
            ? $profile->full_name . ' is a ' . $profile->profession . '. View their professional portfolio built with ' . $siteName . '.'
            : 'View the professional portfolio of ' . $profile->full_name . ', built with ' . $siteName . '.';

        $ogImage = $avatar?->getUrl();

        $seoMeta = (object) [
            'title' => $pageTitle,
            'description' => $description,
            'keywords' => implode(', ', array_filter([$profile->full_name, $profile->profession, 'portfolio', 'professional portfolio'])),
            'og_title' => $profile->full_name . ' - Portfolio',
            'og_description' => $description,
            'og_image' => $ogImage,
            'og_type' => 'profile',
            'canonical_url' => route('portfolio.show', $profile->slug),
            'robots' => 'index,follow',
            'schema_markup' => [
                '@context' => 'https://schema.org',
                '@type' => 'Person',
                'name' => $profile->full_name,
                'description' => $profile->profession ?? $profile->bio,
                'url' => route('portfolio.show', $profile->slug),
                'image' => $ogImage,
                'jobTitle' => $profile->profession,
                'homeLocation' => $profile->location ? ['@type' => 'Place', 'name' => $profile->location] : null,
                'sameAs' => $socialLinks ?: null,
            ],
        ];

        return view('frontend.portfolio.show', compact('profile', 'seoMeta'));
    }
}

<?php

namespace App\Http\Middleware;

use App\Models\Profile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ResolveSubdomainPortfolio
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $baseDomain = config('nashub.portfolio_base_domain', 'nashub.uk');

        if (str_ends_with($host, '.' . $baseDomain) && $host !== $baseDomain && $host !== 'www.' . $baseDomain) {
            $subdomain = str_replace('.' . $baseDomain, '', $host);

            $profile = Cache::remember("subdomain.{$subdomain}", 3600, function () use ($subdomain) {
                return Profile::where('slug', $subdomain)
                    ->where('domain_type', 'subdomain')
                    ->where('status', 'live')
                    ->with(['sections', 'media'])
                    ->first();
            });

            if ($profile) {
                $avatar = $profile->media->where('file_type', 'avatar')->first();
                $socialLinks = $profile->sections
                    ->where('section_type', 'social_links')
                    ->flatMap(fn ($s) => collect($s->content)->pluck('url'))
                    ->filter()
                    ->values()
                    ->toArray();

                $pageTitle = $profile->full_name . ' - Portfolio | NasHub';
                $description = $profile->profession
                    ? $profile->full_name . ' is a ' . $profile->profession . '. View their professional portfolio built with NasHub.'
                    : 'View the professional portfolio of ' . $profile->full_name . ', built with NasHub.';

                $ogImage = $avatar?->getUrl();
                $canonical = 'https://' . $host . '/';

                $seoMeta = (object) [
                    'title' => $pageTitle,
                    'description' => $description,
                    'keywords' => implode(', ', array_filter([$profile->full_name, $profile->profession, 'portfolio', 'professional portfolio'])),
                    'og_title' => $profile->full_name . ' - Portfolio',
                    'og_description' => $description,
                    'og_image' => $ogImage,
                    'og_type' => 'profile',
                    'canonical_url' => $canonical,
                    'robots' => 'index,follow',
                    'schema_markup' => [
                        '@context' => 'https://schema.org',
                        '@type' => 'Person',
                        'name' => $profile->full_name,
                        'description' => $profile->profession ?? $profile->bio,
                        'url' => $canonical,
                        'image' => $ogImage,
                        'jobTitle' => $profile->profession,
                        'homeLocation' => $profile->location ? ['@type' => 'Place', 'name' => $profile->location] : null,
                        'sameAs' => $socialLinks ?: null,
                    ],
                ];

                return response()->view('frontend.portfolio.show', compact('profile', 'seoMeta'));
            }

            abort(404, 'Portfolio not found.');
        }

        return $next($request);
    }
}

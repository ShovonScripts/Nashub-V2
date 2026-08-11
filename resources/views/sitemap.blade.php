<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.0</priority>
        <changefreq>weekly</changefreq>
    </url>
    <url>
        <loc>{{ url('/pricing') }}</loc>
        <priority>0.8</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ now()->format('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ url('/how-it-works') }}</loc>
        <priority>0.7</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ now()->format('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ url('/showcase') }}</loc>
        <priority>0.8</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ now()->format('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ url('/contact') }}</loc>
        <priority>0.6</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ now()->format('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ url('/blog') }}</loc>
        <priority>0.7</priority>
        <changefreq>weekly</changefreq>
        <lastmod>{{ now()->format('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ url('/terms') }}</loc>
        <priority>0.3</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ now()->format('Y-m-d') }}</lastmod>
    </url>
    <url>
        <loc>{{ url('/privacy') }}</loc>
        <priority>0.3</priority>
        <changefreq>monthly</changefreq>
        <lastmod>{{ now()->format('Y-m-d') }}</lastmod>
    </url>
    @foreach($posts as $post)
    <url>
        <loc>{{ url('/blog/' . $post->slug) }}</loc>
        <priority>0.6</priority>
        <changefreq>weekly</changefreq>
        @if($post->published_at)
        <lastmod>{{ $post->published_at->format('Y-m-d') }}</lastmod>
        @endif
    </url>
    @endforeach
    @foreach($profiles as $profile)
    <url>
        <loc>{{ url('/portfolio/' . $profile->slug) }}</loc>
        <priority>0.5</priority>
        <changefreq>monthly</changefreq>
        @if($profile->updated_at)
        <lastmod>{{ $profile->updated_at->format('Y-m-d') }}</lastmod>
        @endif
    </url>
    <url>
        <loc>{{ 'https://' . $profile->slug . '.' . env('PORTFOLIO_BASE_DOMAIN', 'nashub.uk') }}</loc>
        <priority>0.7</priority>
        <changefreq>weekly</changefreq>
        @if($profile->updated_at)
        <lastmod>{{ $profile->updated_at->format('Y-m-d') }}</lastmod>
        @endif
    </url>
    @endforeach
</urlset>

<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<rss version="2.0"
     xmlns:content="http://purl.org/rss/1.0/modules/content/"
     xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ $siteSettings['name'] ?? config('app.name') }} Blog</title>
        <link>{{ url('/blog') }}</link>
        <description>{{ $siteSettings['description'] ?? 'Latest blog posts' }}</description>
        <language>en</language>
        <lastBuildDate>{{ $posts->first()?->published_at?->toRssString() ?? now()->toRssString() }}</lastBuildDate>
        <atom:link href="{{ url('/feed.xml') }}" rel="self" type="application/rss+xml"/>
        @foreach($posts as $post)
        <item>
            <title>{{ $post->title }}</title>
            <link>{{ url('/blog/' . $post->slug) }}</link>
            <guid isPermaLink="true">{{ url('/blog/' . $post->slug) }}</guid>
            <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
            <author>{{ $post->author->email }} ({{ $post->author->name }})</author>
            <description>{{ $post->excerpt ?? substr(strip_tags($post->content), 0, 200) }}</description>
            @if($post->featured_image)
            <enclosure url="{{ $post->featured_image_url }}" type="image/{{ pathinfo($post->featured_image, PATHINFO_EXTENSION) }}"/>
            @endif
        </item>
        @endforeach
    </channel>
</rss>

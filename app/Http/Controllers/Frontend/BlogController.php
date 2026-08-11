<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with('author', 'comments', 'likes')
            ->published()
            ->latest('published_at')
            ->paginate(9);

        $seoMeta = SeoSetting::forPage('blog');

        return view('frontend.blog.index', compact('posts', 'seoMeta'));
    }

    public function feed()
    {
        $posts = BlogPost::with('author')
            ->published()
            ->latest('published_at')
            ->take(50)
            ->get();

        return response()->view('rss', compact('posts'))
            ->header('Content-Type', 'application/rss+xml');
    }

    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)
            ->with(['author', 'comments.user', 'likes'])
            ->firstOrFail();

        if ($post->status !== 'published') {
            abort(404);
        }

        $relatedPosts = BlogPost::with('author')
            ->where('id', '!=', $post->id)
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $seoMeta = (object) [
            'title' => $post->meta_title ?: $post->title,
            'description' => $post->meta_description ?: $post->excerpt,
            'keywords' => $post->meta_keywords,
            'og_title' => $post->og_title ?: $post->meta_title ?: $post->title,
            'og_description' => $post->og_description ?: $post->meta_description ?: $post->excerpt,
            'og_image' => $post->og_image ?: $post->featured_image,
            'og_type' => 'article',
            'canonical_url' => $post->canonical_url ?: route('blog.show', $post->slug),
            'robots' => 'index,follow',
            'schema_markup' => [
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $post->title,
                'description' => $post->excerpt,
                'image' => $post->featured_image,
                'datePublished' => $post->published_at?->toIso8601String(),
                'dateModified' => $post->updated_at->toIso8601String(),
                'author' => [
                    '@type' => 'Person',
                    'name' => $post->author?->name ?? 'NasHub',
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => config('app.name'),
                ],
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => $post->canonical_url ?: route('blog.show', $post->slug),
                ],
            ],
        ];

        return view('frontend.blog.show', compact('post', 'relatedPosts', 'seoMeta'));
    }
}

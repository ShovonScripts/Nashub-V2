<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogComment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with('author')->withCount('allComments', 'likes');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('author', fn ($a) => $a->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($request->get('export') === 'csv') {
            return $this->exportCsv($query->latest()->get());
        }

        $posts = $query->latest()->get();
        return view('admin.blog.index', compact('posts'));
    }

    public function bulk(Request $request)
    {
        $request->validate([
            'ids' => 'required|json',
            'action' => 'required|in:publish,draft,delete',
        ]);

        $ids = json_decode($request->ids, true);
        $posts = BlogPost::whereIn('id', $ids);

        if ($request->action === 'delete') {
            $posts->get()->each->delete();
        } elseif ($request->action === 'publish') {
            $posts->update(['status' => 'published', 'published_at' => now()]);
        } elseif ($request->action === 'draft') {
            $posts->update(['status' => 'draft']);
        }

        return redirect()->route('admin.blog.index')->with('success', 'Bulk action completed.');
    }

    protected function exportCsv($posts)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="blog-posts-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($posts) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Title', 'Author', 'Status', 'Comments', 'Likes', 'Published']);

            foreach ($posts as $p) {
                fputcsv($file, [
                    $p->title,
                    $p->author->name ?? '',
                    $p->status,
                    $p->all_comments_count,
                    $p->likes_count,
                    $p->published_at?->format('Y-m-d') ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:blog_posts,slug',
            'content'          => 'required|string',
            'excerpt'          => 'nullable|string|max:500',
            'featured_image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'status'           => 'required|in:draft,published',
            'meta_title'       => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords'    => 'nullable|string|max:255',
            'og_title'         => 'nullable|string|max:70',
            'og_description'   => 'nullable|string|max:200',
            'og_image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'canonical_url'    => 'nullable|string|max:255',
        ]);

        $data['author_id'] = auth()->id();

        $data['content'] = \Stevebauman\Purify\Facades\Purify::clean($data['content']);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('blog/featured', 'public');
        } else {
            unset($data['featured_image']);
        }

        if ($request->hasFile('og_image')) {
            $data['og_image'] = $request->file('og_image')->store('blog/og', 'public');
        } else {
            unset($data['og_image']);
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        BlogPost::create($data);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post created successfully.');
    }

    public function edit($id)
    {
        $post = BlogPost::findOrFail($id);
        return view('admin.blog.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = BlogPost::findOrFail($id);

        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:blog_posts,slug,' . $id,
            'content'          => 'required|string',
            'excerpt'          => 'nullable|string|max:500',
            'featured_image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'status'           => 'required|in:draft,published',
            'meta_title'       => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords'    => 'nullable|string|max:255',
            'og_title'         => 'nullable|string|max:70',
            'og_description'   => 'nullable|string|max:200',
            'og_image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'canonical_url'    => 'nullable|string|max:255',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('blog/featured', 'public');
        }

        if ($request->hasFile('og_image')) {
            if ($post->og_image) {
                Storage::disk('public')->delete($post->og_image);
            }
            $data['og_image'] = $request->file('og_image')->store('blog/og', 'public');
        }

        if ($data['status'] === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        }

        $data['content'] = \Stevebauman\Purify\Facades\Purify::clean($data['content']);

        $post->update($data);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy($id)
    {
        $post = BlogPost::findOrFail($id);

        // The BlogPost model's deleting hook removes the featured image,
        // OG image and inline editor images not shared with other posts.
        $post->delete();

        return back()->with('success', 'Blog post deleted successfully.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $path = $request->file('image')->store('blog/images', 'public');

        $url = asset('storage/' . $path);

        return response()->json([
            'url' => $url,
        ]);
    }

    public function comments($id)
    {
        $post = BlogPost::with('allComments.user')->findOrFail($id);
        return view('admin.blog.comments', compact('post'));
    }

    public function approveComment($postId, $commentId)
    {
        $comment = BlogPost::findOrFail($postId)
            ->allComments()
            ->findOrFail($commentId);
        $comment->update(['status' => 'approved']);

        return back()->with('success', 'Comment approved.');
    }

    public function rejectComment($postId, $commentId)
    {
        $comment = BlogPost::findOrFail($postId)
            ->allComments()
            ->findOrFail($commentId);
        $comment->update(['status' => 'rejected']);

        return back()->with('success', 'Comment rejected.');
    }

    public function destroyComment($postId, $commentId)
    {
        $comment = BlogPost::findOrFail($postId)
            ->allComments()
            ->findOrFail($commentId);
        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}

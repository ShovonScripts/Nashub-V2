<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogLike;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, $postId)
    {
        $post = BlogPost::findOrFail($postId);

        if ($post->status !== 'published') {
            return response()->json(['error' => 'Post not found'], 404);
        }

        $existing = BlogLike::where('blog_post_id', $postId)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            BlogLike::create([
                'blog_post_id' => $postId,
                'user_id' => auth()->id(),
            ]);
            $liked = true;
        }

        $count = $post->likes()->count();

        if ($request->wantsJson()) {
            return response()->json([
                'liked' => $liked,
                'count' => $count,
            ]);
        }

        return back();
    }
}

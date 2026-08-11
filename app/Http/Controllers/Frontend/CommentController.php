<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $postId)
    {
        $post = BlogPost::findOrFail($postId);

        if ($post->status !== 'published') {
            abort(404);
        }

        $data = $request->validate([
            'content' => 'required|string|min:1|max:2000',
        ]);

        BlogComment::create([
            'blog_post_id' => $post->id,
            'user_id' => auth()->id(),
            'content' => $data['content'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Comment posted successfully.');
    }

    public function destroy($postId, $commentId)
    {
        $comment = BlogComment::where('blog_post_id', $postId)
            ->where('user_id', auth()->id())
            ->findOrFail($commentId);

        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}

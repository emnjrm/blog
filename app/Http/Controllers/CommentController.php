<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $blog->comments()->create($validated);

        return redirect()
            ->route('blogs.show', $blog)
            ->with('success', 'Comment posted.');
    }

    public function destroy(Comment $comment)
    {
        $blogId = $comment->blog_id;
        $comment->delete();

        return redirect()
            ->route('blogs.show', $blogId)
            ->with('success', 'Comment deleted.');
    }
}
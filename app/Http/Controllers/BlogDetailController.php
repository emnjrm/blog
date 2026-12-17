<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;

class BlogDetailController extends Controller
{
    public function show(Blog $blog)
    {
        $blog->load([
            'user',
            'category',
            'tags',
            'comments' => fn ($query) => $query->latest()->with('user'),
        ]);

        $users = User::orderBy('name')->get();

        return view('blog.show', compact('blog', 'users'));
    }
}
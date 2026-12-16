<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $b = Blog::with('user')->latest()->get();
        return view('blog.blog', compact('b'));
    }

    public function create()
    {
        $u = User::all();
        return view('blog.create', compact('u'));
    }

    public function store(Request $req)
    {
        $d = $req->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required',
            'description' => 'required',
            'body' => 'required',
        ]);

        Blog::create($d);
        return redirect('/blogs');
    }
}
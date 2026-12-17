<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;

class TrashController extends Controller
{
    public function index()
    {
        $users = User::onlyTrashed()->latest('deleted_at')->get();
        $blogs = Blog::onlyTrashed()->with('user')->latest('deleted_at')->get();

        return view('trash.index', compact('users', 'blogs'));
    }

    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', "User \"{$user->name}\" restored.");
    }

    public function forceDeleteUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $name = $user->name;

        $user->blogs()->withTrashed()->forceDelete();
        $user->comments()->delete();
        $user->forceDelete();

        return redirect()
            ->route('trash.index')
            ->with('success', "User \"{$name}\" permanently deleted.");
    }

    public function restoreBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', "Blog \"{$blog->title}\" restored.");
    }

    public function forceDeleteBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $title = $blog->title;
        $blog->forceDelete();

        return redirect()
            ->route('trash.index')
            ->with('success', "Blog \"{$title}\" permanently deleted.");
    }
}
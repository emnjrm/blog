<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class BlogController extends Controller
{
    public function index(Request $req)
    {
        $query = Blog::with(['user', 'category'])->latest();

        if ($req->filled('q')) {
            $query->where('title', 'like', '%' . $req->q . '%');
        }

        if ($req->filled('user_id')) {
            $query->where('user_id', $req->user_id);
        }

        if ($req->filled('category_id')) {
            $query->where('category_id', $req->category_id);
        }

        $activeTag = null;
        if ($req->filled('tag')) {
            $activeTag = Tag::find($req->tag);
            $query->whereHas('tags', function ($q) use ($req) {
                $q->where('tags.id', $req->tag);
            });
        }

        $blogs = $query->paginate(9)->withQueryString();
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('blog.blog', compact('blogs', 'users', 'categories', 'activeTag'));
    }

    public function create()
    {
        $blog = null;
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('blog.form', compact('blog', 'users', 'categories', 'tags'));
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'user_id'     => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title'       => 'required|max:255',
            'description' => 'nullable|max:255',
            'body'        => 'required',
            'tags'        => 'nullable|array',
            'tags.*'      => 'exists:tags,id',
        ]);

        $data['body'] = strip_tags(
            $data['body'],
            '<p><br><b><strong><i><em><s><del><u><a><h1><h2><h3><blockquote><ul><ol><li><div>'
        );

        $blog = Blog::create(Arr::except($data, ['tags']));
        $blog->tags()->sync($req->input('tags', []));

        return redirect()->route('blogs.show', $blog)->with('success', 'Blog published');
    }

    public function edit(Blog $blog)
    {
        $blog->load('tags');
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('blog.form', compact('blog', 'users', 'categories', 'tags'));
    }

    public function update(Request $req, Blog $blog)
    {
        $data = $req->validate([
            'user_id'     => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title'       => 'required|max:255',
            'description' => 'nullable|max:255',
            'body'        => 'required',
            'tags'        => 'nullable|array',
            'tags.*'      => 'exists:tags,id',
        ]);

        $data['body'] = strip_tags(
            $data['body'],
            '<p><br><b><strong><i><em><s><del><u><a><h1><h2><h3><blockquote><ul><ol><li><div>'
        );

        $blog->update(Arr::except($data, ['tags']));
        $blog->tags()->sync($req->input('tags', []));

        return redirect()->route('blogs.show', $blog)->with('success', 'Blog updated');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog moved to trash');
    }
}

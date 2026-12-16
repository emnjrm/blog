<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $u = User::withCount('blogs')->get();
        return view('blog.users', compact('u'));
    }

    public function store(Request $req)
    {
        $d = $req->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
        ]);

        User::create($d);
        return redirect('/users')->with('msg', 'User saved');
    }
}
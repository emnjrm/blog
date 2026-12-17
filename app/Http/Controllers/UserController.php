<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('status')
            ->withCount('blogs')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when($request->status_id, function ($query, $statusId) {
                $query->where('status_id', $statusId);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $statuses = Status::orderBy('name')->get();

        return view('blog.users', compact('users', 'statuses'));
    }

    public function create()
    {
        return view('blog.user-form', [
            'user' => new User(),
            'statuses' => Status::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'status_id' => 'nullable|exists:statuses,id',
        ], [
            'email.unique' => 'That email is already used.',
        ]);

        User::create($data);

        return redirect()->route('users.index')->with('success', 'User saved');
    }

    public function edit(User $user)
    {
        return view('blog.user-form', [
            'user' => $user,
            'statuses' => Status::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'status_id' => 'nullable|exists:statuses,id',
        ], [
            'email.unique' => 'That email is already used.',
        ]);

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User moved to trash');
    }
}
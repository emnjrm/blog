@extends('ui.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Users</h4>
        <a href="{{ route('users.create') }}" class="btn btn-dark">Add user</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="q" class="form-control"
                   placeholder="Search name or email" value="{{ request('q') }}">
        </div>

        <div class="col-md-3">
            <select name="status_id" class="form-select">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->id }}"
                        {{ request('status_id') == $status->id ? 'selected' : '' }}>
                        {{ $status->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 d-flex gap-3 align-items-center">
            <button type="submit" class="btn btn-dark">Filter</button>
            <a href="{{ route('users.index') }}">Reset</a>
        </div>
    </form>

    <table class="table align-middle">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Blogs</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><x-status-badge :status="$user->status" /></td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary-emphasis">
                            {{ $user->blogs_count }} {{ $user->blogs_count == 1 ? 'post' : 'posts' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('users.edit', $user) }}">Edit</a>

                       <button type="button" class="btn btn-link text-danger p-0 ms-3"
                               data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                               data-action="{{ route('users.destroy', $user) }}"
                               data-title="Delete user?"
                               data-message="{{ $user->name }} will be moved to Trash. You can restore it later."
                               data-button="Delete">
                            Delete
                       </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No users found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="text-muted small">
        {{ $users->total() }} {{ $users->total() == 1 ? 'user' : 'users' }}
    </p>

    {{ $users->links() }}

    @include('components.delete-modal')
@endsection
@extends('ui.main')

@section('content')
    <h1 class="h3 fw-bold mb-4">Trash</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h2 class="h5 fw-bold mb-3">Users</h2>
    <div class="list-group mb-5">
        @forelse ($users as $user)
            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                <div>
                    <strong class="me-1">{{ $user->name }}</strong>
                    <span class="text-muted small">&middot; deleted {{ $user->deleted_at->diffForHumans() }}</span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <form method="POST" action="{{ route('trash.users.restore', $user->id) }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-link text-success text-decoration-none p-0 small fw-semibold">
                            Restore
                        </button>
                    </form>

                    <button type="button"
                            class="btn btn-link text-danger text-decoration-none p-0 small fw-semibold"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal"
                            data-action="{{ route('trash.users.force', $user->id) }}"
                            data-title="Delete user forever?"
                            data-message="This user and all of their blogs and comments will be permanently removed. This cannot be undone."
                            data-button="Delete forever">
                        Delete forever
                    </button>
                </div>
            </div>
        @empty
            <div class="list-group-item text-muted py-3">No deleted users in Trash.</div>
        @endforelse
    </div>

    <h2 class="h5 fw-bold mb-3">Blogs</h2>
    <div class="list-group">
        @forelse ($blogs as $blog)
            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                <div>
                    <strong class="me-1">{{ $blog->title }}</strong>
                    <span class="text-muted small">
                        &middot; by {{ $blog->user->name ?? 'Unknown Author' }}
                        &middot; deleted {{ $blog->deleted_at->diffForHumans() }}
                    </span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <form method="POST" action="{{ route('trash.blogs.restore', $blog->id) }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-link text-success text-decoration-none p-0 small fw-semibold">
                            Restore
                        </button>
                    </form>

                    <button type="button"
                            class="btn btn-link text-danger text-decoration-none p-0 small fw-semibold"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal"
                            data-action="{{ route('trash.blogs.force', $blog->id) }}"
                            data-title="Delete blog forever?"
                            data-message="This blog will be permanently removed. This cannot be undone."
                            data-button="Delete forever">
                        Delete forever
                    </button>
                </div>
            </div>
        @empty
            <div class="list-group-item text-muted py-3">No deleted blogs in Trash.</div>
        @endforelse
    </div>

    @include('components.delete-modal')
@endsection
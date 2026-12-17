@extends('ui.main')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Blogs</h4>
    <a href="{{ route('blogs.create') }}" class="btn btn-dark">New blog</a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<form method="GET" action="{{ route('blogs.index') }}" class="row g-2 mb-4">
    @if(request()->filled('tag'))
        <input type="hidden" name="tag" value="{{ request('tag') }}">
    @endif
    <div class="col-md-5">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title">
    </div>
    <div class="col-md-3">
        <select name="user_id" class="form-select">
            <option value="">All authors</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-1">
        <button class="btn btn-dark w-100">Filter</button>
    </div>
</form>

@if($activeTag)
    <div class="d-flex align-items-center gap-2 mb-3 small">
        <span class="text-muted">Filtered by tag:</span>
        <span class="badge rounded-pill bg-info-subtle text-info-emphasis">#{{ $activeTag->name }}</span>
        <a href="{{ route('blogs.index', request()->except(['tag', 'page'])) }}" class="text-decoration-none">Clear tag</a>
    </div>
@endif

<div class="row g-3">
    @forelse($blogs as $blog)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    @if($blog->category)
                        <div class="mb-2">
                            <span class="badge bg-light text-primary border">{{ $blog->category->name }}</span>
                        </div>
                    @endif

                    <h6 class="card-title">
                        <a href="{{ route('blogs.show', $blog) }}" class="text-decoration-none text-dark fw-bold">
                            {{ $blog->title }}
                        </a>
                    </h6>

                    <p class="card-text text-muted small flex-grow-1">
                        {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center small pt-2 border-top">
                        <span class="text-muted">
                            {{ $blog->user->name ?? 'Unknown Author' }} &middot; {{ $blog->created_at->format('M j') }}
                        </span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('blogs.edit', $blog) }}" class="text-primary text-decoration-none">Edit</a>

                            <button type="button"
                                    class="btn btn-link btn-sm text-danger p-0 text-decoration-none"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteConfirmModal"
                                    data-action="{{ route('blogs.destroy', $blog) }}"
                                    data-title="Delete blog?"
                                    data-message="{{ $blog->title }} will be moved to Trash. You can restore it later."
                                    data-button="Delete">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p class="text-muted text-center py-4">No blogs found.</p>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $blogs->links('pagination::bootstrap-5') }}
</div>

@include('components.delete-modal')
@endsection

@extends('ui.main')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Blog Content --}}
    <div class="mb-4 pb-4 border-bottom">
        <h1 class="h3 fw-bold mb-2">{{ $blog->title }}</h1>

        <div class="d-flex flex-wrap align-items-center gap-2 text-muted small mb-4">
            <span>{{ $blog->user->name ?? 'Unknown Author' }}</span>

            @if ($blog->category)
                <span class="badge bg-primary-subtle text-primary">{{ $blog->category->name }}</span>
            @endif

            @foreach ($blog->tags as $tag)
                <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}"
                   class="badge rounded-pill bg-info-subtle text-info-emphasis text-decoration-none">
                    #{{ $tag->name }}
                </a>
            @endforeach

            <span>&middot; {{ $blog->created_at->format('M j, Y') }}</span>
        </div>

        <div class="blog-body">
            {!! strip_tags($blog->body, '<p><br><b><strong><i><em><s><del><a><h1><h2><h3><h4><blockquote><ul><ol><li>') !!}
        </div>
    </div>

    {{-- Comments Heading & List --}}
    <h2 class="h5 fw-bold mb-3">Comments ({{ $blog->comments->count() }})</h2>

    @forelse ($blog->comments as $comment)
        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-start">
                <div>
                    <div class="mb-1">
                        <strong class="me-1">{{ $comment->user->name ?? 'Unknown User' }}</strong>
                        <span class="text-muted small">&middot; {{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mb-0">{{ $comment->body }}</p>
                </div>

                <button type="button"
                        class="btn btn-link text-danger text-decoration-none p-0 small"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-action="{{ route('comments.destroy', $comment) }}"
                        data-title="Delete comment?"
                        data-message="This comment will be permanently removed and cannot be undone."
                        data-button="Delete">
                    Delete
                </button>
            </div>
        </div>
    @empty
        <p class="text-muted mb-4">No comments yet. Be the first to comment!</p>
    @endforelse

    {{-- Add Comment Form --}}
    <div class="card mt-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('comments.store', $blog) }}">
                @csrf

                <div class="mb-3" style="max-width: 260px;">
                    <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option value="">Comment as...</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <textarea name="body"
                              rows="3"
                              maxlength="1000"
                              class="form-control @error('body') is-invalid @enderror"
                              placeholder="Write a comment..."
                              required>{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark">Post comment</button>
            </form>
        </div>
    </div>

    @include('components.delete-modal')
@endsection
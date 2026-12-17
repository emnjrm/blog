@extends('ui.main')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
<script src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

<h4 class="mb-3">{{ $blog ? 'Edit blog' : 'Create blog' }}</h4>

<form method="POST" action="{{ $blog ? route('blogs.update', $blog) : route('blogs.store') }}">
    @csrf
    @if($blog)
        @method('PUT')
    @endif

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label small">Author</label>
            <select name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                <option value="" disabled {{ old('user_id', $blog->user_id ?? '') ? '' : 'selected' }}>Choose author...</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id', $blog->user_id ?? '') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label small">Category</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">No category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $blog->category_id ?? '') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label small">Title</label>
        <input type="text" name="title" value="{{ old('title', $blog->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label small">Description</label>
        <input type="text" name="description" value="{{ old('description', $blog->description ?? '') }}" class="form-control @error('description') is-invalid @enderror">
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    @php
        $selectedTags = old('tags', $blog ? $blog->tags->pluck('id')->toArray() : []);
    @endphp
    <div class="mb-3">
        <label class="form-label small d-block">Tags</label>
        @foreach($tags as $tag)
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag-{{ $tag->id }}"
                    {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}>
                <label class="form-check-label small" for="tag-{{ $tag->id }}">#{{ $tag->name }}</label>
            </div>
        @endforeach
    </div>

    <div class="mb-3">
        <label class="form-label small">Body</label>
        <input id="body" type="hidden" name="body" value="{{ old('body', $blog->body ?? '') }}">
        <trix-editor input="body" class="bg-white rounded"></trix-editor>
        @error('body') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-dark">{{ $blog ? 'Save changes' : 'Publish blog' }}</button>
    <a href="{{ route('blogs.index') }}" class="btn btn-link text-muted text-decoration-none">Cancel</a>
</form>
@endsection

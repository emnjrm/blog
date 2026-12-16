@extends('ui.main')

@section('content')
<h4 class="mb-3">Create blog</h4>

<form method="POST" action="/blogs">
    @csrf
    <div class="mb-3">
        <label class="form-label small">Author</label>
        <select name="user_id" class="form-select" required>
            <option value="" disabled selected>Pumili ng author...</option>
            @foreach($u as $x)
                <option value="{{ $x->id }}">{{ $x->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label small">Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label small">Description</label>
        <input type="text" name="description" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label small">Body</label>
        <textarea name="body" rows="4" class="form-control" required></textarea>
    </div>
    <button class="btn btn-dark">Publish blog</button>
</form>
@endsection
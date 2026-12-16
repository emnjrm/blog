@extends('ui.main')

@section('content')
<h4 class="mb-3">Users</h4>

@if(session('msg'))
    <div class="alert alert-success py-2">{{ session('msg') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
@endif

<form method="POST" action="/users" class="row g-2 mb-4 align-items-end">
    @csrf
    <div class="col-md-5">
        <label class="form-label small">Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="col-md-5">
        <label class="form-label small">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="col-md-2">
        <button class="btn btn-dark w-100">Save user</button>
    </div>
</form>

<table class="table">
    <thead>
        <tr><th>Name</th><th>Email</th><th>Blogs</th></tr>
    </thead>
    <tbody>
        @foreach($u as $x)
        <tr>
            <td>{{ $x->name }}</td>
            <td>{{ $x->email }}</td>
            <td><span class="badge bg-light text-dark border">{{ $x->blogs_count }} {{ $x->blogs_count == 1 ? 'post' : 'posts' }}</span></td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
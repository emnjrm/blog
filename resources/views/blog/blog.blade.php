@extends('ui.main')

@section('content')
<h4 class="mb-3">Blogs</h4>

<table class="table">
    <thead>
        <tr><th>Title</th><th>Description</th><th>Author</th><th>Created</th></tr>
    </thead>
    <tbody>
        @foreach($b as $x)
        <tr>
            <td>{{ $x->title }}</td>
            <td>{{ $x->description }}</td>
            <td>{{ $x->user->name }}</td>
            <td>{{ $x->created_at->format('M j, Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
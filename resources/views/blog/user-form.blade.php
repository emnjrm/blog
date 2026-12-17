@extends('ui.main')

@section('content')
    @php($editing = $user->exists)

    <h4 class="mb-3">{{ $editing ? 'Edit user' : 'Add user' }}</h4>

    <form method="POST" action="{{ $editing ? route('users.update', $user) : route('users.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $user->name) }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="text" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $user->email) }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status_id" class="form-select @error('status_id') is-invalid @enderror">
                <option value="">No status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->id }}"
                        {{ old('status_id', $user->status_id) == $status->id ? 'selected' : '' }}>
                        {{ $status->name }}
                    </option>
                @endforeach
            </select>
            @error('status_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark">{{ $editing ? 'Save changes' : 'Save user' }}</button>
        <a href="{{ route('users.index') }}" class="ms-3">Cancel</a>
    </form>
@endsection
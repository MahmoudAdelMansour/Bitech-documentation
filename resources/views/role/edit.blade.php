@extends('app')
@section('title', 'Role')

@section('content')
    <div class="container">
        <h1>Edit Role</h1>

        <form action="{{ route('roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name">Role Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="guard_name">Guard Name</label>
                <select name="guard_name" class="form-control" required>
                    <option value="web" {{ $role->guard_name == 'web' ? 'selected' : '' }}>web</option>
                    <option value="admin" {{ $role->guard_name == 'admin' ? 'selected' : '' }}>admin</option>
                    <option value="api" {{ $role->guard_name == 'api' ? 'selected' : '' }}>api</option>
                </select>
                @error('guard_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection

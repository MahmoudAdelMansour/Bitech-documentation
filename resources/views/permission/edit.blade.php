@extends('app')
@section('title', 'Permission')

@section('content')
    <div class="container">
        <h2 class="mb-4">Edit Permission</h2>

        <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="name">Permission Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $permission->name) }}">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-3">
                <label for="guard_name">Guard</label>
                <select name="guard_name" class="form-control">
                    <option value="web" {{ $permission->guard_name == 'web' ? 'selected' : '' }}>web</option>
                    <option value="admin" {{ $permission->guard_name == 'admin' ? 'selected' : '' }}>admin</option>
                    <option value="api" {{ $permission->guard_name == 'api' ? 'selected' : '' }}>api</option>
                </select>
                @error('guard_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('permissions.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection

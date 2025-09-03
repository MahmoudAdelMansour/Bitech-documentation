@extends('app')
@section('title', 'Permission')

@section('content')
    <div class="container">
        <h2 class="mb-4">Create Permission</h2>

        <form action="{{ route('permissions.store') }}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label for="name">Permission Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter permission name" value="{{ old('name') }}">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group mb-3">
                <label for="guard_name">Guard</label>
                <select name="guard_name" class="form-control">
                    <option value="web" selected>web</option>
                    <option value="admin">admin</option>
                    <option value="api">api</option>
                </select>
                @error('guard_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-success">Create</button>
            <a href="{{ route('permissions.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection

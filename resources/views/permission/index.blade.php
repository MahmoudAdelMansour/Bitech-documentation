@extends('app')
@section('title', 'Permission')

@section('content')
    <div class="container">
        <h2 class="mb-4">Permissions List</h2>

        <a href="{{ route('permissions.create') }}" class="btn btn-primary mb-3">+ Create New Permission</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Guard</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($permission as $perm)
                <tr>
                    <td>{{ $perm->id }}</td>
                    <td>{{ $perm->name }}</td>
                    <td>{{ $perm->guard_name }}</td>
                    <td>
                        <a href="{{ route('permissions.edit', $perm->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('permissions.destroy', $perm->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No Permissions Found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection

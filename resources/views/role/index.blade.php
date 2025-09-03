@extends('app')
@section('title', 'Role')
@section('content')
    <div class="container">
        <h1>Roles</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('roles.create') }}" class="btn btn-primary mb-3">+ Create Role</a>

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>#ID</th>
                <th>Role Name</th>
                <th>Guard Name</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($role as $r)
                <tr>
                    <td>{{ $r->id }}</td>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->guard_name ?? 'web' }}</td>
                    <td>
                        <a href="{{ route('roles.edit', $r->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('roles.destroy', $r->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure to delete this role?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No Roles Found</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection

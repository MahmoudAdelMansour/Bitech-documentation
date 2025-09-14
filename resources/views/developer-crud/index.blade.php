@extends('app')

@section('title', 'Developers')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Developers</h1>
        <a href="{{ route('developers.create') }}" class="btn btn-primary">Create Developer</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Package</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($developers as $developer)
            <tr>
                <td>{{ $developer->name }}</td>
                <td>{{ $developer->email }}</td>
                <th>{{ optional($developer->package)->name }}</th>
                <td>
                    <a href="{{ route('developers.show', $developer->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('developers.edit', $developer->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('developers.destroy', $developer->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center">No Developers Found</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection

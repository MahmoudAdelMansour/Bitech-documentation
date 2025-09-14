@extends('app')

@section('title', 'Developer Details')

@section('content')
    <h1>Developer Details</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>Name:</strong> {{ $developer->name }}</li>
        <li class="list-group-item"><strong>Email:</strong> {{ $developer->email }}</li>
        <li class="list-group-item"><strong>Package: </strong>{{ $developer->package?->name ?? 'No Package Assigned' }}</li>
    </ul>

    <a href="{{ route('developers.index') }}" class="btn btn-primary">Back</a>
@endsection

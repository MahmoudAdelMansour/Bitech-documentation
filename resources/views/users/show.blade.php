@extends('users.app')

@section('title', 'View User')

@section('content')
    <h1>User Details</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>Name:</strong> {{ $user->name }}</li>
        <li class="list-group-item"><strong>Email:</strong> {{ $user->email }}</li>
    </ul>

    <a href="{{ route('users.index') }}" class="btn btn-primary">Back</a>
@endsection

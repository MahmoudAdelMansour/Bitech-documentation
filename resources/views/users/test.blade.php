{{--<!-- resources/views/users/create.blade.php -->--}}

{{--@extends('app')--}}

{{--@section('content')--}}
{{--    <div class="container">--}}
{{--        <h2>Create New User</h2>--}}

{{--        @if ($errors->any())--}}
{{--            <div class="alert alert-danger">--}}
{{--                <ul>--}}
{{--                    @foreach ($errors->all() as $error)--}}
{{--                        <li>{{ $error }}</li>--}}
{{--                    @endforeach--}}
{{--                </ul>--}}
{{--            </div>--}}
{{--        @endif--}}

{{--        <form action="{{ route('users.store') }}" method="POST">--}}
{{--            @csrf--}}

{{--            <!-- Name -->--}}
{{--            <div class="mb-3">--}}
{{--                <label for="name" class="form-label">User Name</label>--}}
{{--                <input type="text" name="name" class="form-control" id="name" placeholder="Enter name"--}}
{{--                       value="{{ old('name') }}" required>--}}
{{--            </div>--}}

{{--            <!-- Email -->--}}
{{--            <div class="mb-3">--}}
{{--                <label for="email" class="form-label">Email Address</label>--}}
{{--                <input type="email" name="email" class="form-control" id="email" placeholder="Enter email"--}}
{{--                       value="{{ old('email') }}" required>--}}
{{--            </div>--}}

{{--            <!-- Password -->--}}
{{--            <div class="mb-3">--}}
{{--                <label for="password" class="form-label">Password</label>--}}
{{--                <input type="password" name="password" class="form-control" id="password" placeholder="Enter password"--}}
{{--                       required>--}}
{{--            </div>--}}

{{--            <button type="submit" class="btn btn-primary">Create User</button>--}}
{{--        </form>--}}
{{--    </div>--}}
{{--@endsection--}}

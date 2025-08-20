@extends('auth.app_auth')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg rounded-3">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-center">Register</h1>

                    <form method="POST" action="{{ route('post-register') }}">
                        @csrf

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-success w-100">Register</button>
                    </form>

                    <hr>

                    <div class="text-center">
                        <a href="{{ route('LoginForm') }}">Already have an account? Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

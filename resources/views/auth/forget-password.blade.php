@extends('auth.app_auth')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg rounded-3">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-center">Forgot Password</h1>

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
                    </form>

                    <hr>
                    <div class="text-center">
                        <a href="{{ route('LoginForm') }}">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

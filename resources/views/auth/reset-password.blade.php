@extends('auth.app_auth')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg rounded-3">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-center">Reset Password</h1>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" value="{{ $email }}" readonly>
                        </div>
                        <!-- New Password -->
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-success w-100">Reset Password</button>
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

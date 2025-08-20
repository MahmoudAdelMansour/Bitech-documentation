@extends('auth.app_auth')

@section('content')
    <div class="container text-center mt-5">
        <h2>Please verify your email</h2>

        @if (session('message'))
            <div class="alert alert-success mt-3">
                {{ session('message') }}
            </div>
        @endif

        <p class="mt-3">
            We have sent a verification link to your email address.
            If you didn’t receive it, click the button below:
        </p>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">
                Resend Verification Email
            </button>
        </form>
    </div>
@endsection

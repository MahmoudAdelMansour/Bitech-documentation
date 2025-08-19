@extends('dashboard.app')

@section('title', 'Dashboard')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm rounded p-4">
        <h2 class="fw-bold mb-3">Welcome Back 🎉</h2>
        <p class="text-muted">This is your mini dashboard. Use the menu on the left to navigate.</p>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white p-3">
                    <h5>Total Users</h5>
                    <p class="fs-4 fw-bold">1,240</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-success text-white p-3">
                    <h5>Reports</h5>
                    <p class="fs-4 fw-bold">320</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-warning text-dark p-3">
                    <h5>Pending Tasks</h5>
                    <p class="fs-4 fw-bold">15</p>
                </div>
            </div>
        </div>
    </div>
@endsection

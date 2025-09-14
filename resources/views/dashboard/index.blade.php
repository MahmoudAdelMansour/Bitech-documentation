@extends('app')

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

    <?php
        $countDeveloper =\App\Domains\User\Models\Developer::count();
        $countEndPoint = \App\Domains\Documentation\Models\Document::Count();
    ?>
    <div class="card shadow-sm rounded p-4">
        <h2 class="fw-bold mb-3">Welcome Back 🎉</h2>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white p-3">
                    <h5>Total Developers</h5>
                    <p class="fs-4 fw-bold">{{$countDeveloper}}</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-success text-white p-3">
                    <h5>APi End Point</h5>
                    <p class="fs-4 fw-bold">{{$countEndPoint}}</p>
                </div>
            </div>

{{--            <div class="col-md-4">--}}
{{--                <div class="card bg-warning text-dark p-3">--}}
{{--                    <h5>Pending Tasks</h5>--}}
{{--                    <p class="fs-4 fw-bold">15</p>--}}
{{--                </div>--}}
{{--            </div>--}}
        </div>
    </div>
@endsection

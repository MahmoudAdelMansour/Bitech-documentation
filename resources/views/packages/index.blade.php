@extends('app')

@section('title', 'Packages')

@section('content')
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Our Packages</h1>
            <p class="text-muted">Choose the plan that best suits your needs</p>
            <a href="{{ route('packages.create') }}" class="btn btn-success btn-lg mt-3">+ Add Package</a>
        </div>

        <div class="row justify-content-center">
            @foreach($packages as $package)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center shadow-lg border-0 rounded-4">
                        <div class="card-header bg-primary text-white py-4 rounded-top-4">
                            <h3 class="mb-0">{{ $package->name }}</h3>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted mb-3">{{ Str::limit($package->description, 120) }}</p>
                            <h2 class="fw-bold mb-3">${{ number_format($package->price, 2) }}</h2>
                            <p><strong>Limit:</strong> {{ $package->limited }}</p>
                            <p>
                                <span class="badge {{ $package->is_active ? 'bg-success' : 'bg-secondary' }} px-3 py-2 fs-6">
                                    {{ $package->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </p>
                        </div>
                        <div class="card-footer bg-light rounded-bottom-4">
                            <div class="d-flex justify-content-around">
                                <a href="{{ route('packages.show', $package->id) }}" class="btn btn-outline-primary btn-lg">View</a>
                                <a href="{{ route('packages.edit', $package->id) }}" class="btn btn-outline-warning btn-lg">Edit</a>
                                <form action="{{ route('packages.destroy', $package->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-lg"
                                            onclick="return confirm('Delete this package?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

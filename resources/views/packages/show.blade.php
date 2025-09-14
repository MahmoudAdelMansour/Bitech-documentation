@extends('app')

@section('title', 'View Package')

@section('content')
    <div class="container">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white py-4 rounded-top-4">
                <h2 class="mb-0">{{ $package->name }}</h2>
            </div>
            <div class="card-body p-5">
                <p><strong>Slug:</strong> {{ $package->slug }}</p>
                <p><strong>Description:</strong> {{ $package->description }}</p>
                <p><strong>Limit:</strong> {{ $package->limited }}</p>
                <p><strong>Price:</strong> ${{ number_format($package->price, 2) }}</p>
                <p>
                    <span class="badge {{ $package->is_active ? 'bg-success' : 'bg-secondary' }} px-3 py-2 fs-6">
                        {{ $package->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </p>
            </div>
            <div class="card-footer bg-light rounded-bottom-4 d-flex justify-content-between">
                <a href="{{ route('packages.index') }}" class="btn btn-secondary btn-lg">Back</a>
                <a href="{{ route('packages.edit', $package->id) }}" class="btn btn-warning btn-lg">Edit</a>
            </div>
        </div>
    </div>
@endsection

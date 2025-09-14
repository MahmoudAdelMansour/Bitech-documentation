<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Available Packages')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('developer.docs') }}">
            Api Documentation
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Settings Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-sliders-h me-1"></i>Settings
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="settingsDropdown">
                        <li>
                            <a class="dropdown-item text-muted" href="{{ route('developer.subscription') }}">
                                <i class="fas fa-credit-card me-2"></i> subscription
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item text-muted" href="{{ route('profile') }}">
                                <i class="fas fa-user-cog me-2"></i> Profile Settings
                            </a>
                        </li>
{{--                        <li>--}}
{{--                            <a class="dropdown-item text-muted" href="#">--}}
{{--                                <i class="fas fa-user-cog me-2"></i> Profile Settings--}}
{{--                            </a>--}}
{{--                        </li>--}}
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-danger" href="{{ route('Logout') }}">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <div class="container py-5" style="margin-top: 30px;">
        <h1 class="text-center mb-5">Choose Your Package</h1>

        <div class="row justify-content-center">
            @foreach($packages as $package)
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-lg h-100 text-center">
                        <div class="card-header bg-primary text-white py-3">
                            <h4 class="my-0">{{ $package->name }}</h4>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h2 class="card-title pricing-card-title mb-3">
                                ${{ number_format($package->price, 2) }}
                                <small class="text-muted fs-6">/mo</small>
                            </h2>
                            <p class="text-muted mb-3">{{ Str::limit($package->description, 120) }}</p>
                            <ul class="list-unstyled mb-4">
                                <li><strong>Limit:</strong> {{ $package->limited }}</li>
                                <li>
                                    <span class="badge {{ $package->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $package->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </li>
                            </ul>
                            <form action="#" class="mt-auto">
                                @csrf
                                <button type="submit" class="btn btn-lg btn-outline-primary w-100">
                                    <i class="fas fa-credit-card me-2"></i> Subscribe
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


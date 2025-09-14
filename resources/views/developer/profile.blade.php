<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BITECH PFP Api Reference')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('developer.docs') }}">
            <i class="fas fa-book me-2"></i>Api Documentation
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
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li>
                            <a class="dropdown-item" href="{{ route('developer.subscription') }}">
                                <i class="fas fa-credit-card me-2 text-primary"></i> Subscription
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" id="themeToggle">
                                <i class="fas fa-moon me-2 text-warning"></i> Switch to Dark Mode
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="fas fa-user-cog me-2 text-success"></i> Profile Settings
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-danger fw-bold" href="{{ route('Logout') }}">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">

    {{-- Back Button --}}
    <div style="float: right;padding: 10px;margin-top: 10px;">
        <a href="{{ route('developer.docs') }}" class="btn btn-secondary">
            ⬅ Back to End Point Test
        </a>
    </div>

    <div class="row justify-content-center" style="margin-top: 10px;">
        <div class="col-md-8">

            {{-- Developer Info --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i> Developer Info</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name: </strong> {{ $profile->name }}</p>
                    <p><strong>Email: </strong> {{ $profile->email }}</p>
                </div>
            </div>

            {{-- Package Info --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-box me-2"></i> Package Info</h5>
                </div>
                <div class="card-body">
                    @if($profile->package)
                        <ul class="list-group list-group-flush">
                            <p><strong>Name: </strong> {{ $profile->package->name }}</p>
                            <p><strong>Description: </strong> {{ $profile->package->description }}</p>
                            <p><strong>Limit: </strong> {{ $profile->package->limited }}</p>
                            <p class="">
                                <strong>Status:</strong>
                                <span class="badge {{ $profile->package->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $profile->package->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </p>
                            <p class="">
                                <strong>Price: </strong>
                                {{ $profile->package->price ? $profile->package->price . ' $' : 'Free' }}
                            </p>
                        </ul>
                    @else
                        <p class="text-muted">No Package Assigned</p>
                    @endif
                </div>
            </div>

            {{-- Subscription Info --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-file-contract me-2"></i> Subscription Info</h5>
                </div>
                <div class="card-body">
                    @if($profile->subscription)
                        <ul class="list-group list-group-flush">
                            <p><strong>Start: </strong> {{ \Carbon\Carbon::parse($profile->subscription->start)->format('d M Y') }}</p>
                            <p><strong>End: </strong> {{ \Carbon\Carbon::parse($profile->subscription->end)->format('d M Y') }}</p>
                            <p><strong>Remaining: </strong> {{ number_format($profile->subscription->remaining) }}</p>
                        </ul>
                    @else
                        <p class="text-muted">No Subscription Found</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const body = document.body;
        const toggleBtn = document.getElementById("themeToggle");

        if (localStorage.getItem("theme") === "dark") {
            body.classList.add("dark-mode");
            toggleBtn.innerHTML = '<i class="fas fa-sun me-2"></i> Switch to Light Mode';
        }

        toggleBtn.addEventListener("click", function (e) {
            e.preventDefault();
            body.classList.toggle("dark-mode");

            if (body.classList.contains("dark-mode")) {
                localStorage.setItem("theme", "dark");
                toggleBtn.innerHTML = '<i class="fas fa-sun me-2"></i> Switch to Light Mode';
            } else {
                localStorage.setItem("theme", "light");
                toggleBtn.innerHTML = '<i class="fas fa-moon me-2"></i> Switch to Dark Mode';
            }
        });
    });
</script>
@yield('scripts')
</body>
</html>

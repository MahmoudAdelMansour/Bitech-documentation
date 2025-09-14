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
<body>
<style>
    body.dark-mode .head-mune{
        background-color: #2c2c2c;
        border-color: #2c2c2c;
        color: #fff;
    }

    body.dark-mode {

    }
</style>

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
{{--                        <li>--}}
{{--                            <a class="dropdown-item text-muted" href="#" id="themeToggle">--}}
{{--                                <i class="fas fa-moon me-2"></i> Switch to Dark Mode--}}
{{--                            </a>--}}
{{--                        </li>--}}
                        <li>
                            <a class="dropdown-item text-muted" href="{{ route('profile') }}">
                                <i class="fas fa-user-cog me-2"></i> Profile Settings
                            </a>
                        </li>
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

<div class="sidebar">
    <div class="sidebar-header head-mune">
        <h4>API Sections</h4>
    </div>
    <ul class="list-group">
        <li class="list-group-item">
            <a href="#agency">About us</a>
        </li>
        <li class="list-group-item">
            <a href="#introduction">Introduction</a>
        </li>
        <li class="list-group-item">
            <a href="#error">Errors</a>
        </li>
        @foreach($documents as $document)
            <li class="list-group-item item-by-id">
                <a href="#{{ $document->title }}">{{ $document->title }}</a>
            </li>
        @endforeach
    </ul>
</div>

<div class="content-wrapper">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-triangle-exclamation me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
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

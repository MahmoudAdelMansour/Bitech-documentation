{{--<!DOCTYPE html>--}}
{{--<html lang="en">--}}
{{--<head>--}}
{{--    <meta charset="UTF-8">--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1.0">--}}
{{--    <title>@yield('title', 'Users')</title>--}}

{{--    <!-- Bootstrap 5 -->--}}
{{--    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">--}}
{{--    <!-- Font Awesome -->--}}
{{--    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">--}}
{{--    <link href="{{ asset('css/style.css') }}">--}}
{{--</head>--}}
{{--<body class="bg-light">--}}

{{--<!-- Navbar -->--}}
{{--<nav class="navbar navbar-expand-lg navbar-dark bg-dark">--}}
{{--    <div class="container-fluid">--}}
{{--        <a class="navbar-brand fw-bold" href="#">--}}
{{--            <i class="fas fa-book me-2"></i>Api Documentation--}}
{{--        </a>--}}
{{--        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"--}}
{{--                data-bs-target="#navbarNav" aria-controls="navbarNav"--}}
{{--                aria-expanded="false" aria-label="Toggle navigation">--}}
{{--            <span class="navbar-toggler-icon"></span>--}}
{{--        </button>--}}

{{--        <div class="collapse navbar-collapse" id="navbarNav">--}}
{{--            <ul class="navbar-nav ms-auto">--}}
{{--                <li class="nav-item">--}}
{{--                    <a class="nav-link active" href="{{ route('admin-dashboard') }}">--}}
{{--                        <i class="fas fa-chart-line me-1"></i>Dashboard--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--                <li class="nav-item">--}}
{{--                    <a class="nav-link" href="#">--}}
{{--                        <i class="fas fa-sliders-h me-1"></i>Settings--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--                <li class="nav-item">--}}
{{--                    <a class="nav-link text-danger" href="{{ route('Logout') }}">--}}
{{--                        <i class="fas fa-right-from-bracket me-1"></i>Logout--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--            </ul>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</nav>--}}

{{--<!-- Main Container -->--}}
{{--<div class="container-fluid mt-4">--}}
{{--    @if(session('success'))--}}
{{--        <div class="alert alert-success alert-dismissible fade show" role="alert">--}}
{{--            <i class="fas fa-circle-check me-2"></i>{{ session('success') }}--}}
{{--            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>--}}
{{--        </div>--}}
{{--    @endif--}}

{{--    @if(session('error'))--}}
{{--        <div class="alert alert-danger alert-dismissible fade show" role="alert">--}}
{{--            <i class="fas fa-triangle-exclamation me-2"></i>{{ session('error') }}--}}
{{--            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>--}}
{{--        </div>--}}
{{--    @endif--}}

{{--    <div class="row">--}}
{{--        <!-- Sidebar -->--}}
{{--        <div class="col-md-4 col-lg-2 bg-white shadow-sm p-3 rounded">--}}
{{--            <nav id="sidebarMenu" class="collapse d-lg-block sidebar collapse bg-white">--}}
{{--                <div class="position-sticky">--}}
{{--                    <div class="list-group list-group-flush mx-3 mt-4">--}}
{{--                        <a href="{{ route('admin-dashboard') }}"--}}
{{--                           class="list-group-item list-group-item-action py-2 ripple {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}">--}}
{{--                            <i class="fas fa-chart-line fa-fw me-3"></i><span>Main Dashboard</span>--}}
{{--                        </a>--}}

{{--                        <a href="{{ route('developers.index') }}"--}}
{{--                           class="list-group-item list-group-item-action py-2 ripple {{ request()->routeIs('developers.*') ? 'active' : '' }}">--}}
{{--                            <i class="fas fa-user-gear fa-fw me-3"></i><span>Developers</span>--}}
{{--                        </a>--}}

{{--                        <a href="{{ route('management.index') }}"--}}
{{--                           class="list-group-item list-group-item-action py-2 ripple {{ request()->routeIs('management.*') ? 'active' : '' }}">--}}
{{--                            <i class="fas fa-user-cog fa-fw me-3"></i><span>Manage Roles & Permissions</span>--}}
{{--                        </a>--}}

{{--                        <a href="{{ route('roles.index') }}"--}}
{{--                           class="list-group-item list-group-item-action py-2 ripple {{ request()->routeIs('roles.*') ? 'active' : '' }}">--}}
{{--                            <i class="fas fa-user-tag fa-fw me-3"></i><span>Roles</span>--}}
{{--                        </a>--}}

{{--                        <a href="{{ route('permissions.index') }}"--}}
{{--                           class="list-group-item list-group-item-action py-2 ripple {{ request()->routeIs('permissions.*') ? 'active' : '' }}">--}}
{{--                            <i class="fas fa-key fa-fw me-3"></i><span>Permissions</span>--}}
{{--                        </a>--}}

{{--                        <a href="{{ route('documents.index') }}"--}}
{{--                           class="list-group-item list-group-item-action py-2 ripple {{ request()->routeIs('documents.*') ? 'active' : '' }}">--}}
{{--                            <i class="fas fa-database fa-fw me-3"></i><span>End Points</span>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </nav>--}}
{{--        </div>--}}
{{--        <!-- Sidebar -->--}}

{{--        <!-- Content -->--}}
{{--        <div class="col-md-8 col-lg-10">--}}
{{--            @yield('content')--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}


{{--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>--}}
{{--<script src="{{ asset('js/script.js') }}"></script>--}}
{{--@yield('scripts')--}}
{{--</body>--}}
{{--</html>--}}

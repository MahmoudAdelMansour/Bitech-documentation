<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Users')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        /* ======================
           Base
           ====================== */
        body {
            margin: 0;
            overflow: hidden;
            background: #f8f9fa;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ======================
           Dark Mode
           ====================== */
        body.dark-mode {
            background-color: #212529;
            color: #e9ecef;
        }

        /* ======================
           Navbar
           ====================== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }
        .navbar-nav .nav-link {
            font-size: 14px;
            transition: color 0.2s ease;
        }
        .navbar-nav .nav-link:hover {
            color: #ffc107 !important;
        }
        body.dark-mode .navbar {
            background-color: #000 !important;
        }

        /* ======================
           Sidebar
           ====================== */
        .sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            height: calc(100vh - 56px);
            width: 250px;
            overflow-y: auto;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            border-right: 1px solid #dee2e6;
            padding-top: 15px;
        }
        .sidebar .list-group-item {
            border: none;
            border-radius: 0;
            padding: 10px 12px;
            font-size: 14px;
        }
        .sidebar .list-group-item.active {
            background: #0d6efd;
            color: #fff;
            font-weight: bold;
        }
        .sidebar .list-group-item i {
            width: 20px;
        }
        body.dark-mode .sidebar {
            background-color: #2c2c2c;
            color: #f8f9fa;
            border-right: 1px solid #444;
        }
        body.dark-mode .sidebar .list-group-item {
            background: #2c2c2c;
            color: #f8f9fa;
        }
        body.dark-mode .sidebar .list-group-item.active {
            background: #0d6efd !important;
            color: #fff;
        }

        /* ======================
           Content
           ====================== */
        .content-wrapper {
            margin-top: 56px;
            margin-left: 250px;
            height: calc(100vh - 56px);
            overflow-y: auto;
            padding: 20px;
        }

        /* ======================
           Alerts, Cards, Dropdown
           ====================== */
        .alert {
            font-size: 14px;
        }
        body.dark-mode .card,
        body.dark-mode .alert,
        body.dark-mode .dropdown-menu {
            background-color: #343a40;
            color: #f8f9fa;
        }

        /* ======================
           Tables
           ====================== */
        body.dark-mode .table {
            color: #dee2e6;
            background-color: #2a2d32;
            border-color: #495057;
        }
        body.dark-mode .table th,
        body.dark-mode .table td {
            color: #e9ecef;
            border: 1px solid #495057;
            vertical-align: middle;
        }
        body.dark-mode .table thead th {
            background-color: #1f2328;
            color: #f8f9fa;
            border-bottom: 2px solid #495057;
        }
        body.dark-mode .table tbody tr {
            background-color: #2c2f36;
        }
        body.dark-mode .table tbody tr:nth-child(even) {
            background-color: #24272b;
        }
        body.dark-mode .table tbody tr:hover {
            background-color: #343a40;
            color: #fff;
            transition: background-color 0.2s ease;
        }

        /* ======================
           Forms
           ====================== */
        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background-color: #2c2f36;
            border: 1px solid #495057;
            color: #f8f9fa;
        }
        body.dark-mode .form-control:focus,
        body.dark-mode .form-select:focus {
            background-color: #343a40;
            border-color: #0d6efd;
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
        }
        body.dark-mode textarea.form-control {
            background-color: #2c2f36;
            color: #f8f9fa;
        }
        body.dark-mode .form-label,
        body.dark-mode .form-check-label {
            color: #f8f9fa;
        }
        body.dark-mode .form-check-input {
            background-color: #2c2f36;
            border: 1px solid #495057;
        }
        body.dark-mode .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        /* ======================
           Buttons
           ====================== */
        body.dark-mode .btn {
            border-radius: 6px;
            font-weight: 500;
        }
        body.dark-mode .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        body.dark-mode .btn-secondary {
            background-color: #495057;
            border-color: #495057;
            color: #fff;
        }
        body.dark-mode .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }

    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">
            <i class="fas fa-book me-2"></i>Api Documentation
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-danger" href="{{ route('Logout') }}">
                        <i class="fas fa-right-from-bracket me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
    <div class="list-group list-group-flush mx-2">
        <a href="{{ route('admin-dashboard') }}"
           class="list-group-item list-group-item-action {{ request()->routeIs('admin-dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-line me-2"></i>Main Dashboard
        </a>

        <a href="{{ route('developers.index') }}"
           class="list-group-item list-group-item-action {{ request()->routeIs('developers.*') ? 'active' : '' }}">
            <i class="fas fa-user-gear me-2"></i>Developers
        </a>

        <a href="{{ route('management.index') }}"
           class="list-group-item list-group-item-action {{ request()->routeIs('management.*') ? 'active' : '' }}">
            <i class="fas fa-user-cog me-2"></i>Manage Roles & Permissions
        </a>

        <a href="{{ route('roles.index') }}"
           class="list-group-item list-group-item-action {{ request()->routeIs('roles.*') ? 'active' : '' }}">
            <i class="fas fa-user-tag me-2"></i>Roles
        </a>

        <a href="{{ route('permissions.index') }}"
           class="list-group-item list-group-item-action {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
            <i class="fas fa-key me-2"></i>Permissions
        </a>

        <a href="{{ route('packages.index') }}"
           class="list-group-item list-group-item-action {{ request()->routeIs('package.*') ? 'active' : '' }}">
            <i class="fas fa-database me-2"></i>Packages
        </a>

        <a href="{{ route('documents.index') }}"
           class="list-group-item list-group-item-action {{ request()->routeIs('documents.*') ? 'active' : '' }}">
            <i class="fas fa-database me-2"></i>End Points
        </a>

    </div>
</div>

<!-- Content -->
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
<script src="{{ asset('js/script.js') }}"></script>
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

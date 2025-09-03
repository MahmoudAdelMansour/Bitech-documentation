<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BITECH PFP Api Reference')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            padding-top: 70px;
            background: #f8f9fa;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar */
        .navbar-nav .nav-link {
            font-size: 14px;
            transition: color 0.2s ease;
        }
        .navbar-nav .nav-link:hover {
            color: #ffc107 !important;
        }

        /* Sidebar */
        .sidebar {
            position: sticky;
            top: 80px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            border-radius: 6px;
        }
        .sidebar h5 {
            font-weight: bold;
            margin-bottom: 15px;
            font-size: 16px;
        }
        .sidebar .list-group-item {
            border: 1px solid #dee2e6;
            border-radius: 0;
            padding: 10px 12px;
            font-size: 14px;
        }
        .sidebar .list-group-item:first-child {
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
        }
        .sidebar .list-group-item:last-child {
            border-bottom-left-radius: 6px;
            border-bottom-right-radius: 6px;
        }
        .sidebar .list-group-item a {
            color: #0d6efd;
            text-decoration: none;
            display: block;
        }
        .sidebar .list-group-item a:hover {
            text-decoration: underline;
        }

        /* Content */
        .col-md-9.col-lg-10 {
            padding: 15px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">
            Api Documentation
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
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Container -->
<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2">
            <div class="p-3 sidebar">
                <h5>Menu</h5>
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
                        <li class="list-group-item">
                            <a href="#{{ $document->title }}">{{ $document->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>

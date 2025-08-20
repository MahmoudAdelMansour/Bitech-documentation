<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Api Documentation</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Settings</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="{{ route('Logout') }}">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Container -->
<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 bg-white shadow-sm p-3 rounded">
            <h5 class="fw-bold mb-3">Menu</h5>
            <ul class="list-group">
                <li class="list-group-item"><a href="{{ route('users.index') }}" class="text-decoration-none">Users</a></li>
                <li class="list-group-item"><a href="#" class="text-decoration-none">Reports</a></li>
                <li class="list-group-item"><a href="#" class="text-decoration-none">Analytics</a></li>
            </ul>
        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

    const disapringToastMessage = () => {
        const toastNode = document.querySelector('.alert');
        setInterval(() => {
            toastNode.style.opacity = "0";
            toastNode.style.display = 'none';
        }, 3000)
    }

    disapringToastMessage()

</script>
</body>
</html>

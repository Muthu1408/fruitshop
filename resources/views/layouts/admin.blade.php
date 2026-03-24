<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: 600;
        }

        .sidebar {
            height: 100vh;
            background: #fff;
            border-right: 1px solid #e5e5e5;
        }

        .sidebar .nav-link {
            color: #333;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover {
            background-color: #f1f3f5;
        }

        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
        }

        .content {
            padding: 20px;
        }
    </style>

</head>

<body>

<!-- Top Navbar -->
<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">

        <span class="navbar-brand">⚙️ Admin Panel</span>

        <a href="/admin/logout" class="btn btn-danger btn-sm">
            Logout
        </a>

    </div>
</nav>

<!-- Layout -->
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-3">

            <h6 class="text-muted mb-3">MENU</h6>

            <ul class="nav flex-column">

                {{-- Future Dashboard --}}
                {{--
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="/admin/dashboard">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                --}}

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/products') ? 'active' : '' }}" href="/admin/products">
                        <i class="bi bi-box-seam me-2"></i> Products
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/orders') ? 'active' : '' }}" href="/admin/orders">
                        <i class="bi bi-cart me-2"></i> Orders
                    </a>
                </li>

            </ul>

        </div>

        <!-- Main Content -->
        <div class="col-md-10 content">

            @yield('content')

        </div>

    </div>
</div>

</body>
</html>

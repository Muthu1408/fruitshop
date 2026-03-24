<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>Admin Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .login-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .form-control {
            border-radius: 8px;
        }

        .btn {
            border-radius: 8px;
        }

        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
        }
    </style>

</head>

<body>

<!-- Back Button -->
<a href="{{ url('/') }}" class="btn btn-secondary back-btn">
    ← Back
</a>

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="col-md-4">

        <div class="login-card">

            <h3 class="text-center fw-bold mb-4">Admin Login</h3>

            <!-- Error Message -->
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="/admin/login">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2">
                    Login
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>Checkout</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 20px;
        }

        .checkout-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .form-control {
            border-radius: 8px;
        }

        .btn {
            border-radius: 8px;
        }
    </style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="#">🍎 Fruit Store</a>

        <div class="ms-auto d-flex align-items-center">
            <a href="/cart" class="btn btn-success btn-sm me-2">Cart</a>
            <a href="/products" class="btn btn-primary btn-sm me-2">Products</a>
            <a href="/my-orders" class="btn btn-info btn-sm me-2">My Orders</a>
            <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
        </div>

    </div>
</nav>

<!-- Content -->
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6 col-lg-5">

            <div class="checkout-card">

                <h3 class="fw-bold mb-4 text-center">Checkout</h3>

                <form method="POST" action="/place-order">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" rows="3" class="form-control" placeholder="Enter delivery address" required></textarea>
                    </div>

                    <button class="btn btn-success w-100 py-2">
                        Place Order
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>

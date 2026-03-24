<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>My Orders</title>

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

        .table-container {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .table th {
            background-color: #f1f3f5;
        }

        .table td, .table th {
            vertical-align: middle;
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
            <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
        </div>

    </div>
</nav>

<!-- Content -->
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">My Orders</h3>
    </div>

    <div class="table-container">

        @if($orders->count() > 0)

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Customer Name</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->id }}</td>
                            <td>{{ $order->name }}</td>
                            <td class="text-success fw-semibold">₹{{ $order->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else

            <!-- Empty State -->
            <div class="text-center py-5">
                <h5 class="text-muted">No orders found</h5>
                <a href="/products" class="btn btn-primary mt-3">Start Shopping</a>
            </div>

        @endif

    </div>

</div>

</body>
</html>

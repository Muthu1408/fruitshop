<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>Cart</title>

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

        .cart-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .table th {
            background-color: #f1f3f5;
        }

        .btn {
            border-radius: 8px;
        }

        .qty-box {
            min-width: 30px;
            text-align: center;
            font-weight: 600;
        }

        .grand-total {
            font-size: 18px;
            font-weight: 600;
            color: #198754;
        }
    </style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="#">🍎 Fruit Store</a>

        <div class="ms-auto d-flex align-items-center">
            <a href="/products" class="btn btn-primary btn-sm me-2">Products</a>
            <a href="/my-orders" class="btn btn-info btn-sm me-2">My Orders</a>
            <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
        </div>

    </div>
</nav>

<!-- Content -->
<div class="container py-4">

    <h3 class="fw-bold mb-4">Your Cart</h3>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="cart-card">

        @php $grandTotal = 0; @endphp

        @if(count($cart) > 0)

            <div class="table-responsive">

                <table class="table align-middle text-center">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($cart as $id => $item)

                            @php
                                $total = $item['price'] * $item['quantity'];
                                $grandTotal += $total;
                            @endphp

                            <tr>

                                <td class="fw-semibold">{{ $item['name'] }}</td>

                                <td>₹{{ $item['price'] }}</td>

                                <!-- Quantity -->
                                <td>
                                    <div class="d-flex justify-content-center align-items-center">

                                        <form action="/cart/decrease/{{ $id }}" method="POST">
                                            @csrf
                                            <button class="btn btn-outline-danger btn-sm">-</button>
                                        </form>

                                        <span class="mx-3 qty-box">
                                            {{ $item['quantity'] }}
                                        </span>

                                        <form action="/cart/increase/{{ $id }}" method="POST">
                                            @csrf
                                            <button class="btn btn-outline-success btn-sm">+</button>
                                        </form>

                                    </div>
                                </td>

                                <td class="fw-semibold">₹{{ $total }}</td>

                                <td>
                                    <a href="/remove-from-cart/{{ $id }}"
                                       class="btn btn-outline-danger btn-sm">
                                        Remove
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- Footer -->
            <div class="d-flex justify-content-between align-items-center mt-3">

                <a href="/products" class="btn btn-secondary">
                    ← Continue Shopping
                </a>

                <div class="text-end">
                    <div class="grand-total mb-2">
                        Grand Total: ₹{{ $grandTotal }}
                    </div>

                    <a href="/checkout" class="btn btn-success px-4">
                        Proceed to Checkout
                    </a>
                </div>

            </div>

        @else

            <!-- Empty Cart -->
            <div class="text-center py-5">
                <h5 class="text-muted">Your cart is empty</h5>
                <a href="/" class="btn btn-primary mt-3">
                    Browse Products
                </a>
            </div>

        @endif

    </div>

</div>

</body>
</html>

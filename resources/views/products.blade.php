<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>Products</title>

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

        .card {
            border: none;
            border-radius: 12px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .card img {
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .btn {
            border-radius: 8px;
        }

        .product-title {
            font-weight: 600;
        }

        .price {
            font-size: 18px;
            font-weight: 600;
        }

        .alert {
            border-radius: 10px;
        }
    </style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="#"> Fruit Store</a>

        <div class="ms-auto d-flex align-items-center">

            <a href="/cart" class="btn btn-success btn-sm me-2">Cart</a>

            @if(session('user_id'))
                <a href="/my-orders" class="btn btn-info btn-sm me-2">My Orders</a>
                <a href="/logout" class="btn btn-danger btn-sm me-2">Logout</a>
            @else
                <a href="/login" class="btn btn-primary btn-sm me-2">Login</a>
                <a href="/register" class="btn btn-success btn-sm me-2">Register</a>
            @endif

            <a href="/admin/login" class="btn btn-warning btn-sm">Admin</a>

        </div>
    </div>
</nav>

<!-- Content -->
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Products</h3>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">

        @foreach($products as $product)

            <div class="col-md-4 col-lg-3">

                <div class="card h-100 shadow-sm">

                    <!-- Image -->
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}"
                             height="200"
                             style="object-fit:cover;">
                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5 class="product-title">{{ $product->name }}</h5>

                        <p class="text-muted small">
                            {{ Str::limit($product->description, 80) }}
                        </p>

                        <div class="mt-auto">
                            <div class="price text-success mb-2">
                                ₹{{ $product->price }}
                            </div>

                            <form action="/add-to-cart/{{ $product->id }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">
                                    Add to Cart
                                </button>
                            </form>
                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>

</body>
</html>

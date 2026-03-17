<!DOCTYPE html>
<html>
<head>

<title>Products</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<span class="navbar-brand">Fruit Store</span>

<a href="/admin/login" class="btn btn-warning">Admin Login</a>

</div>

</nav>


<div class="container mt-4">

<h2 class="mb-4">Products</h2>

<div class="row">

@foreach($products as $product)

<div class="col-md-4">

<div class="card mb-4 shadow-sm">

<!-- Product Image -->
<img src="{{ asset('storage/'.$product->image) }}" class="card-img-top" height="200" style="object-fit:cover;">

<div class="card-body">

<h5 class="card-title">{{ $product->name }}</h5>

<p class="card-text">{{ $product->description }}</p>

<h6 class="text-success">₹{{ $product->price }}</h6>

</div>

</div>

</div>

@endforeach

</div>

</div>

</body>
</html>

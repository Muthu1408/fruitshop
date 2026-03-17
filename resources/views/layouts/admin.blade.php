<!DOCTYPE html>
<html>
<head>

<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container-fluid">

<a class="navbar-brand">Admin Panel</a>

<a href="/admin/logout" class="btn btn-danger">Logout</a>

</div>

</nav>


<div class="container-fluid">

<div class="row">

<div class="col-md-2 bg-light vh-100 p-3">

<h5>Menu</h5>

<ul class="nav flex-column">

{{-- <li class="nav-item">
<a class="nav-link" href="/admin/dashboard">Dashboard</a>
</li> --}}

<li class="nav-item">
<a class="nav-link" href="/admin/products">Products</a>
</li>

</ul>

</div>

<div class="col-md-10 p-4">

@yield('content')

</div>

</div>

</div>

</body>
</html>

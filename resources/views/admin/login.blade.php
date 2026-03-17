<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<!-- Back Button -->
<div class="mt-3">
<a href="{{ url('/') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="row justify-content-center align-items-center" style="height:90vh">

<div class="col-md-4">

<div class="card shadow">

<div class="card-header text-center bg-dark text-white">
<h4>Admin Login</h4>
</div>

<div class="card-body">

<form method="POST" action="/admin/login">

@csrf

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" placeholder="Enter username">
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" placeholder="Enter password">
</div>

<button type="submit" class="btn btn-primary w-100">Login</button>

</form>

@if(session('error'))
<div class="alert alert-danger mt-3">
{{ session('error') }}
</div>
@endif

</div>

</div>

</div>

</div>

</div>

</body>
</html>

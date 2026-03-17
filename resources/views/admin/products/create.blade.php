@extends('layouts.admin')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h4>Add New Product</h4>
</div>

<div class="card-body">

@if ($errors->any())
<div class="alert alert-danger">
<ul class="mb-0">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif


<form method="POST" action="/admin/products/store" enctype="multipart/form-data">

@csrf

<div class="mb-3">

<label class="form-label">Product Name</label>

<input type="text" name="name" class="form-control" placeholder="Enter product name">

</div>


<div class="mb-3">

<label class="form-label">Description</label>

<textarea name="description" class="form-control" rows="4" placeholder="Enter product description"></textarea>

</div>


<div class="mb-3">

<label class="form-label">Price</label>

<input type="number" name="price" class="form-control" placeholder="Enter price">

</div>


<div class="mb-3">

<label class="form-label">Product Image</label>

<input type="file" name="image" class="form-control">

</div>


<div class="d-flex justify-content-between">

<a href="/admin/products" class="btn btn-secondary">
Back
</a>

<button type="submit" class="btn btn-success">
Save Product
</button>

</div>

</form>

</div>

</div>

</div>

@endsection

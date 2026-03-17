@extends('layouts.admin')

@section('content')

<h2>Edit Product</h2>

<form method="POST" action="/admin/products/update/{{ $product->id }}" enctype="multipart/form-data">

@csrf

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" value="{{ $product->name }}" class="form-control">
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control">{{ $product->description }}</textarea>
</div>

<div class="mb-3">
<label>Price</label>
<input type="text" name="price" value="{{ $product->price }}" class="form-control">
</div>

<button class="btn btn-primary">Update</button>

</form>

@endsection

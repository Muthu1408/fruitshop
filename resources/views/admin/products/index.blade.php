@extends('layouts.admin')

@section('content')

<h2 class="mb-3">Products</h2>

<a href="/admin/products/create" class="btn btn-primary mb-3">Add Product</a>

<table class="table table-bordered table-striped align-middle text-center">

<thead class="table-dark">

<tr>
{{-- <th style="width:70px;">ID</th> --}}
<th style="width:100px;">Image</th>
<th>Name</th>
<th style="width:120px;">Price</th>
<th style="width:200px;">Action</th>
</tr>

</thead>

<tbody>

@foreach($products as $product)

<tr>

{{-- <td>{{ $product->id }}</td> --}}

<td>
<img src="{{ asset('storage/'.$product->image) }}"
     width="60"
     height="60"
     style="object-fit:cover; border-radius:6px;">
</td>

<td class="text-start">{{ $product->name }}</td>

<td class="text-success fw-bold">₹{{ $product->price }}</td>

<td>
<a href="/admin/products/edit/{{ $product->id }}" class="btn btn-warning btn-sm">Edit</a>

<a href="/admin/products/delete/{{ $product->id }}"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to delete this product?')">
   Delete
</a>
</td>

</tr>

@endforeach

</tbody>

</table>

@endsection

@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Products</h4>

    <a href="/admin/products/create" class="btn btn-primary">
        + Add Product
    </a>
</div>

<div class="card shadow-sm border-0 rounded-3">

    <div class="card-body">

        @if($products->count() > 0)

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th style="width:80px;">Image</th>
                            <th>Name</th>
                            <th style="width:120px;">Price</th>
                            <th class="text-end" style="width:180px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($products as $product)

                            <tr>

                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             class="rounded shadow-sm"
                                             width="50"
                                             height="50"
                                             style="object-fit:cover;">
                                    @else
                                        <span class="text-muted small">No Image</span>
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    {{ $product->name }}
                                </td>

                                <td class="text-success fw-semibold">
                                    ₹{{ $product->price }}
                                </td>

                                <td class="text-end">

                                    <a href="/admin/products/edit/{{ $product->id }}"
                                       class="btn btn-outline-warning btn-sm me-1">
                                        Edit
                                    </a>

                                    <a href="/admin/products/delete/{{ $product->id }}"
                                       class="btn btn-outline-danger btn-sm"
                                       onclick="return confirm('Delete this product?')">
                                        Delete
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <!-- Empty State -->
            <div class="text-center py-5">
                <h6 class="text-muted">No products available</h6>
                <a href="/admin/products/create" class="btn btn-primary mt-3">
                    Add Your First Product
                </a>
            </div>

        @endif

    </div>

</div>

@endsection

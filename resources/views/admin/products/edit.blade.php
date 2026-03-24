@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Edit Product</h4>
</div>

<div class="card shadow-sm border-0 rounded-3">

    <div class="card-body">

        <!-- Errors -->
        @if ($errors->any())
            <div class="alert alert-danger shadow-sm">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/admin/products/update/{{ $product->id }}" enctype="multipart/form-data">
            @csrf

            <div class="row">

                <!-- Left -->
                <div class="col-md-8">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Product Name</label>
                        <input type="text" name="name"
                               value="{{ $product->name }}"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="4"
                                  class="form-control" required>{{ $product->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price</label>
                        <input type="number" name="price"
                               value="{{ $product->price }}"
                               class="form-control" required>
                    </div>

                </div>

                <!-- Right -->
                <div class="col-md-4">

                    @if($product->image)
                        <div class="mb-3 text-center">
                            <label class="form-label fw-semibold d-block">Current Image</label>
                            <img src="{{ asset('storage/'.$product->image) }}"
                                 class="img-fluid rounded shadow-sm mb-2"
                                 style="max-height:150px; object-fit:cover;">
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Change Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                </div>

            </div>

            <!-- Actions -->
            <div class="d-flex justify-content-between mt-3">

                <a href="/admin/products" class="btn btn-secondary">
                    ← Back
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    Update Product
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

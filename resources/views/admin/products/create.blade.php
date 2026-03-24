@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Add Product</h4>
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

        <form method="POST" action="/admin/products/store" enctype="multipart/form-data">
            @csrf

            <div class="row">

                <!-- Left -->
                <div class="col-md-8">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Product Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Enter product description" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price</label>
                        <input type="number" name="price" class="form-control" placeholder="Enter price" required>
                    </div>

                </div>

                <!-- Right -->
                <div class="col-md-4">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Product Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                </div>

            </div>

            <!-- Actions -->
            <div class="d-flex justify-content-between mt-3">

                <a href="/admin/products" class="btn btn-secondary">
                    ← Back
                </a>

                <button type="submit" class="btn btn-success px-4">
                    Save Product
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Order Details</h4>
</div>

<!-- Order Summary -->
<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body">

        <div class="row">

            <div class="col-md-4">
                <p class="text-muted mb-1">Customer</p>
                <h6 class="fw-semibold">{{ $order->name }}</h6>
            </div>

            <div class="col-md-4">
                <p class="text-muted mb-1">Address</p>
                <h6 class="fw-semibold">{{ $order->address }}</h6>
            </div>

            <div class="col-md-4 text-md-end">
                <p class="text-muted mb-1">Total Amount</p>
                <h5 class="text-success fw-bold">₹{{ $order->total }}</h5>
            </div>

        </div>

    </div>
</div>

<!-- Products -->
<div class="card shadow-sm border-0 rounded-3">

    <div class="card-body">

        <h5 class="mb-3">Products</h5>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($order->items as $item)

                        <tr>

                            <td class="fw-semibold">
                                {{ $item->product->name }}
                            </td>

                            <td>₹{{ $item->price }}</td>

                            <td>{{ $item->quantity }}</td>

                            <td class="text-end fw-semibold">
                                ₹{{ $item->price * $item->quantity }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

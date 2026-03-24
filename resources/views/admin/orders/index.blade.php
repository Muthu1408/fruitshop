@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Orders</h4>
</div>

<div class="card shadow-sm border-0 rounded-3">

    <div class="card-body">

        @if($orders->count() > 0)

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Customer Name</th>
                            <th>Total Amount</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($orders as $order)

                            <tr>

                                <td class="fw-semibold">
                                    {{ $order->name }}
                                </td>

                                <td class="text-success fw-semibold">
                                    ₹{{ $order->total }}
                                </td>

                                <td class="text-end">
                                    <a href="/admin/orders/{{ $order->id }}"
                                       class="btn btn-outline-primary btn-sm">
                                        View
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
                <h6 class="text-muted">No orders found</h6>
            </div>

        @endif

    </div>

</div>

@endsection

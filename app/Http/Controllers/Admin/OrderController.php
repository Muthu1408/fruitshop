<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{

    // Show all orders
    public function index()
    {
        $orders = Order::latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    // Show single order details
    public function show($id)
    {
        $order = Order::with('items.product')->find($id);

        return view('admin.orders.show', compact('order'));
    }

    public function customerOrders()
{

    if(!session()->has('user_id')){
        return redirect('/login');
    }

    $orders = Order::where('user_id',session('user_id'))->latest()->get();

    return view('orders', compact('orders'));
}
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{

    // Add to cart
    public function add($id)
    {
        $product = Product::find($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])){

            $cart[$id]['quantity']++;

        } else {

            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->price,
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success','Product added to cart');
    }


    // Show cart
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart', compact('cart'));
    }


    // Remove item
    public function remove($id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect('/cart');
    }

    public function increase($id)
{
    $cart = session()->get('cart');

    if(isset($cart[$id])){
        $cart[$id]['quantity']++;
        session()->put('cart', $cart);
    }

    return redirect('/cart');
}


public function decrease($id)
{
    $cart = session()->get('cart');

    if(isset($cart[$id])){

        if($cart[$id]['quantity'] > 1){
            $cart[$id]['quantity']--;
        } else {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);
    }

    return redirect('/cart');
}

public function checkout()
{
    // ✅ ADD HERE
    if(!session()->has('user_id')){
        return redirect('/login');
    }

    $cart = session()->get('cart', []);

    return view('checkout', compact('cart'));
}


public function placeOrder(Request $request)
{

    if(!session()->has('user_id')){
        return redirect('/login');
    }

    $cart = session()->get('cart');

    if(!$cart){
        return redirect('/cart');
    }

    $total = 0;

    foreach($cart as $item){
        $total += $item['price'] * $item['quantity'];
    }

    $order = Order::create([
        'user_id' => session('user_id'),
        'name'=>$request->name,
        'address'=>$request->address,
        'total'=>$total
    ]);

    foreach($cart as $id => $item){

        OrderItem::create([
            'order_id'=>$order->id,
            'product_id'=>$id,
            'quantity'=>$item['quantity'],
            'price'=>$item['price']
        ]);
    }

    session()->forget('cart');

    return redirect('/')->with('success','Order placed successfully');
}
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;


class ProductController extends Controller
{

    public function index()
    {
        $products = Product::all();

        return view('admin.products.index',compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
{
    $path = null;

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('products', 'public');
    }

    Product::create([
        'name' => $request->name,
        'price' => $request->price,
        'description' => $request->description,
        'image' => $path
    ]);

    return redirect('/admin/products');
}

    public function delete($id)
    {
        Product::find($id)->delete();

        return redirect('/admin/products');
    }


    public function edit($id)
{
$product = Product::find($id);
return view('admin.products.edit',compact('product'));
}

public function update(Request $request,$id)
{

$product = Product::find($id);

$product->update([
'name'=>$request->name,
'description'=>$request->description,
'price'=>$request->price
]);

return redirect('/admin/products');

}

}

<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|-----------------------------------------
| Customer Product Page
|-----------------------------------------
*/

Route::get('/', [ProductController::class,'index']);


/*
|-----------------------------------------
| Admin Login
|-----------------------------------------
*/

Route::get('/admin/login',[AdminAuthController::class,'login']);
Route::post('/admin/login',[AdminAuthController::class,'authenticate']);
Route::get('/admin/logout',[AdminAuthController::class,'logout']);


/*
|-----------------------------------------
| Admin Product CRUD
|-----------------------------------------
*/

Route::get('/admin/products',[AdminProductController::class,'index']);

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/admin/products/create',[AdminProductController::class,'create']);

Route::post('/admin/products/store',[AdminProductController::class,'store']);

Route::get('/admin/products/edit/{id}',[AdminProductController::class,'edit']);

Route::post('/admin/products/update/{id}',[AdminProductController::class,'update']);

Route::get('/admin/products/delete/{id}',[AdminProductController::class,'delete']);

Route::get('/admin/orders', [OrderController::class,'index']);

Route::get('/admin/orders/{id}', [OrderController::class,'show']);

Route::get('/my-orders', [OrderController::class,'customerOrders']);


Route::post('/add-to-cart/{id}', [CartController::class,'add']);
Route::get('/cart', [CartController::class,'index']);
Route::get('/remove-from-cart/{id}', [CartController::class,'remove']);
Route::post('/cart/increase/{id}', [CartController::class,'increase']);
Route::post('/cart/decrease/{id}', [CartController::class,'decrease']);

Route::get('/checkout', [CartController::class,'checkout']);
Route::post('/place-order', [CartController::class,'placeOrder']);


Route::get('/register',[AuthController::class,'showRegister']);
Route::post('/register',[AuthController::class,'register']);

Route::get('/login',[AuthController::class,'showLogin']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/logout',[AuthController::class,'logout']);

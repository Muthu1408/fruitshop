<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;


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

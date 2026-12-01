<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Routes Kategori
Route::resource('categories', CategoryController::class);

// Routes Produk
Route::resource('products', ProductController::class);

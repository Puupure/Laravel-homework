<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/', [ProductController::class, 'home']);

Route::get('/products', [ProductController::class, 'products']);

Route::get('/product', [ProductController::class, 'product']);

Route::get('/form', [ProductController::class, 'form']);

Route::post('/form', [ProductController::class, 'save']);

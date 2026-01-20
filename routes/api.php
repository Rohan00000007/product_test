<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductController;

Route::get('products/fetch', [ProductController::class, 'fetchFromExternal']);
Route::apiResource('products', ProductController::class);
// Route::patch('products/{product}/status', [ProductController::class, 'toggleStatus']);
Route::patch('products/{id}/status', [ProductController::class, 'toggleStatus']);

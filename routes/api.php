<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products/trashed', [ProductController::class, 'trashed']);
Route::post('/products/{id}/restore', [ProductController::class, 'restore']);
Route::delete('/products/{id}/force-delete', [ProductController::class, 'forceDelete']);
Route::apiResource('products', ProductController::class);


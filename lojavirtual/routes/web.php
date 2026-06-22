<?php

use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'index']);

Route::get('/products/new', [ProductsController::class, 'create']);
Route::post('/products/new', [ProductsController::class, 'store']);

Route::get('/products', [ProductsController::class, 'index']);

Route::get('/products/update/{id}', [ProductsController::class, 'edit']);
Route::post('/products/update/', [ProductsController::class, 'update']);

Route::get('/products/delete/{id}', [ProductsController::class, 'destroy']);

use App\Http\Controllers\SuppliersController;

Route::get('/suppliers', [SuppliersController::class, 'index']);
Route::get('/suppliers/new', [SuppliersController::class, 'create']);
Route::post('/suppliers/new', [SuppliersController::class, 'store']);
Route::get('/suppliers/update/{id}', [SuppliersController::class, 'edit']);
Route::post('/suppliers/update', [SuppliersController::class, 'update']);
Route::get('/suppliers/delete/{id}', [SuppliersController::class, 'destroy']);

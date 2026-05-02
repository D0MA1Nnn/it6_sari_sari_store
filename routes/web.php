<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('categories.index'));

Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);
Route::resource('products', ProductController::class)->except(['create', 'edit', 'show']);
Route::resource('suppliers', SupplierController::class)->except(['create', 'edit', 'show']);
Route::resource('stock-in', StockInController::class)
    ->parameters(['stock-in' => 'stockIn'])
    ->except(['create', 'edit', 'show']);
Route::resource('stock-out', StockOutController::class)
    ->parameters(['stock-out' => 'stockOut'])
    ->except(['create', 'edit', 'show']);
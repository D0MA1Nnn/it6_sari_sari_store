<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BlockListController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PaymentTermController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReasonController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ViolationController;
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
Route::resource('stocks', StockController::class)->except(['create', 'edit', 'show']);
Route::resource('reasons', ReasonController::class)->except(['create', 'edit', 'show']);
Route::resource('transactions', TransactionController::class)->except(['create', 'edit', 'show']);
Route::resource('customers', CustomerController::class)->except(['create', 'edit', 'show']);
Route::resource('payment-methods', PaymentMethodController::class)
    ->parameters(['payment-methods' => 'paymentMethod'])
    ->except(['create', 'edit', 'show']);
Route::resource('payment-terms', PaymentTermController::class)
    ->parameters(['payment-terms' => 'paymentTerm'])
    ->except(['create', 'edit', 'show']);
Route::resource('violations', ViolationController::class)->except(['create', 'edit', 'show']);
Route::resource('block-lists', BlockListController::class)
    ->parameters(['block-lists' => 'blockList'])
    ->except(['create', 'edit', 'show']);

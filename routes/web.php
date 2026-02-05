<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductScanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\Product;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/history', [ProductScanController::class, 'index'])->name('product_scans.index');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductScanController::class, 'create'])->name('product_scans.create');
Route::post('/products', [ProductScanController::class, 'storeForm'])->name('product_scans.storeForm');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::patch('/products/{id}/stock', [ProductController::class, 'updateStock'])->name('products.updateStock');

Route::get('/api/orders/latest', [OrderController::class, 'latest']);

// Tải file hóa đơn txt cho một đơn hàng
Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
// hien thi hoa don
Route::get('/orders/{order}', [OrderController::class, 'show'])
     ->name('orders.show');

Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])
     ->name('orders.invoice');

Route::get('/orders/{order}', [OrderController::class, 'show'])
     ->name('orders.show');
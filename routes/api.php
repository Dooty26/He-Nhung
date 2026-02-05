
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ScannedBarcodeController;

// API không cần CSRF token
Route::post('/orders', [OrderController::class, 'store']);

// Lấy thông tin sản phẩm theo barcode (dùng bởi form trên máy tính)
Route::get('/products/{barcode}', function ($barcode) {
    $product = \App\Models\Product::where('barcode', $barcode)->first();

    if ($product) {
        return response()->json([
            'name'  => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
        ]);
    }

    return response()->json(['error' => 'Not found'], 404);
});

// Điện thoại gửi barcode lên đây (chấp nhận cả GET và POST)
// GET dùng cho các app chỉ mở được URL dạng: /api/scanned-barcodes?barcode=123...
Route::match(['get', 'post'], '/scanned-barcodes', [ScannedBarcodeController::class, 'store']);

// Máy tính poll barcode mới nhất
Route::get('/scanned-barcodes/latest', [ScannedBarcodeController::class, 'latest']);


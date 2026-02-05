<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem; 
use App\Models\Product;
use Illuminate\Http\Request;

class ProductScanController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $query = Order::with('orderItems.product');

        // Lọc theo khoảng thời gian
        if ($fromDate) {
            $query->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        $orders = $query->latest()->paginate(10);

        // Tính tổng tiền theo filter
        $totalRevenue = Order::query()
            ->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
            ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate))
            ->sum('total_amount');

        // Tổng số đơn hàng
        $totalOrders = Order::query()
            ->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
            ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate))
            ->count();

        return view('product_scans.index', compact('orders', 'totalRevenue', 'totalOrders', 'fromDate', 'toDate'));
    }

    public function create()
    {
        return view('product_scans.create');
    }

    public function storeForm(Request $request)
    {
        $data = $request->validate([
            // Cho phép dùng chung form cho cả thêm mới và cập nhật theo barcode
            'barcode' => 'required|string|max:255',
            'name'    => 'required|string|max:255',
            'price'   => 'required|integer|min:0',
            'stock'   => 'required|integer|min:0',
        ]);

        // Nếu barcode đã tồn tại thì cập nhật SP đó, ngược lại thì tạo mới
        $product = Product::where('barcode', $data['barcode'])->first();

        if ($product) {
            $product->update([
                'name'  => $data['name'],
                'price' => $data['price'],
                'stock' => $data['stock'],
            ]);

            $message = 'Đã cập nhật sản phẩm';
        } else {
            Product::create([
                'barcode' => $data['barcode'],
                'name'    => $data['name'],
                'price'   => $data['price'],
                'stock'   => $data['stock'],
            ]);

            $message = 'Đã thêm sản phẩm mới';
        }

        return redirect()->route('product_scans.create')->with('success', $message);
    }
}
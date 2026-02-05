<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Danh sách + tìm kiếm
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $products = Product::query()
            ->when($search, function($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('barcode', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(20);
        
        return view('products.index', compact('products', 'search'));
    }

    // Form chỉnh sửa
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Cập nhật sản phẩm
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $data = $request->validate([
            'barcode' => 'required|string|max:255|unique:products,barcode,' . $id,
            'name'    => 'required|string|max:255',
            'price'   => 'required|integer|min:0',
            'stock'   => 'required|integer|min:0',
        ]);

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Đã cập nhật sản phẩm');
    }

    // Xóa sản phẩm
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Kiểm tra đã có đơn hàng chưa
        if ($product->orderItems()->exists()) {
            return redirect()->route('products.index')
                ->with('error', 'Không thể xóa sản phẩm đã có trong đơn hàng');
        }
        
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Đã xóa sản phẩm');
    }

    // Cập nhật nhanh số lượng (AJAX)
    public function updateStock(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $data = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $product->update(['stock' => $data['stock']]);

        return response()->json([
            'status' => 'ok',
            'message' => 'Đã cập nhật tồn kho'
        ]);
    }
}

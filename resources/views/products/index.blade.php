@extends('layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="bg-white shadow-md rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">📦 Danh sách sản phẩm</h1>
        <a href="{{ route('product_scans.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            ➕ Thêm sản phẩm
        </a>
    </div>

    <!-- Form tìm kiếm -->
    <form method="GET" action="{{ route('products.index') }}" class="mb-6">
        <div class="flex gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" 
                   placeholder="Tìm theo tên hoặc mã vạch..."
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                🔍 Tìm
            </button>
            @if($search)
                <a href="{{ route('products.index') }}" 
                   class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 transition">
                    ✖ Xóa lọc
                </a>
            @endif
        </div>
    </form>

    @if($products->isEmpty())
        <p class="text-gray-500">
            @if($search)
                Không tìm thấy sản phẩm nào với từ khóa "{{ $search }}".
            @else
                Chưa có sản phẩm nào.
            @endif
        </p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead class="bg-blue-500 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left">Mã vạch</th>
                        <th class="py-3 px-4 text-left">Tên sản phẩm</th>
                        <th class="py-3 px-4 text-right">Giá</th>
                        <th class="py-3 px-4 text-center">Tồn kho</th>
                        <th class="py-3 px-4 text-center">Trạng thái</th>
                        <th class="py-3 px-4 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-mono text-sm">{{ $product->barcode }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $product->name }}</td>
                            <td class="py-3 px-4 text-right text-green-600 font-bold">
                                {{ number_format($product->price) }}đ
                            </td>
                            <td class="py-3 px-4 text-center">
                                <form method="POST" action="{{ route('products.updateStock', $product->id) }}" 
                                      class="inline-block update-stock-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="stock" value="{{ $product->stock }}" min="0"
                                           class="w-20 px-2 py-1 border border-gray-300 rounded text-center 
                                           @if($product->stock == 0) text-red-600 font-bold border-red-400
                                           @elseif($product->stock < 10) text-orange-600 font-semibold border-orange-400
                                           @else text-gray-700 @endif"
                                           onchange="this.form.submit()">
                                </form>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($product->stock == 0)
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">
                                        Hết hàng
                                    </span>
                                @elseif($product->stock < 10)
                                    <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-xs font-semibold">
                                        Sắp hết
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                        Còn hàng
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('products.edit', $product->id) }}" 
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                                        ✏️ Sửa
                                    </a>
                                    <form method="POST" action="{{ route('products.destroy', $product->id) }}" 
                                          onsubmit="return confirm('Xác nhận xóa sản phẩm này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                                            🗑️ Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $products->appends(['search' => $search])->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.update-stock-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const url = this.action;
        
        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'ok') {
                // Hiển thị thông báo thành công (tùy chọn)
                alert('✓ Đã cập nhật tồn kho');
            }
        })
        .catch(error => {
            alert('✗ Lỗi: ' + error);
        });
    });
});
</script>
@endpush
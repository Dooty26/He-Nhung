@extends('layouts.app')

@section('title', 'Thêm sản phẩm')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">➕ Thêm sản phẩm mới</h1>

    <form method="POST" action="{{ route('product_scans.storeForm') }}" class="space-y-4" id="productForm">
        @csrf

        <!-- Mã vạch -->
        <div>
                 <label class="block text-gray-700 font-semibold mb-2">Mã vạch:</label>
                 <input type="text" name="barcode" id="barcodeInput" required
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                     placeholder="Quét hoặc dán mã vạch từ điện thoại">
                 <p id="barcodeHint" class="text-xs text-gray-500 mt-1"></p>
            @error('barcode')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tên sản phẩm -->
        <div>
                 <label class="block text-gray-700 font-semibold mb-2">Tên sản phẩm:</label>
                 <input type="text" name="name" id="nameInput" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Nhập tên sản phẩm">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Giá -->
        <div>
                 <label class="block text-gray-700 font-semibold mb-2">Giá bán (VNĐ):</label>
                 <input type="number" name="price" id="priceInput" min="0" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Nhập giá bán">
            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Số lượng tồn kho -->
        <div>
                 <label class="block text-gray-700 font-semibold mb-2">Số lượng:</label>
                 <input type="number" name="stock" id="stockInput" min="0" value="0" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Nhập số lượng">
            @error('stock')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nút submit -->
        <div class="flex justify-between items-center">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                💾 Lưu sản phẩm
            </button>
            <a href="{{ route('product_scans.index') }}"
               class="text-blue-600 hover:underline">
                ← Xem lịch sử
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Form trên MÁY TÍNH: tự nhận barcode do ĐIỆN THOẠI gửi lên server,
// rồi dùng barcode đó để tra thông tin sản phẩm.
document.addEventListener('DOMContentLoaded', function () {
    const barcodeInput = document.getElementById('barcodeInput');
    const nameInput = document.getElementById('nameInput');
    const priceInput = document.getElementById('priceInput');
    const stockInput = document.getElementById('stockInput');
    const infoHint = document.getElementById('barcodeHint');

    if (!barcodeInput) return;

    // Lấy thông tin sản phẩm theo barcode (nếu đã có trong DB)
    async function fetchProductByBarcode(barcode) {
        if (!barcode) return;

        infoHint.textContent = 'Đang kiểm tra mã vạch trên hệ thống...';
        infoHint.classList.remove('text-red-500');
        infoHint.classList.add('text-gray-500');

        try {
            const response = await fetch(`/api/products/${encodeURIComponent(barcode)}`);

            if (response.ok) {
                const data = await response.json();

                if (data && data.name) {
                    nameInput.value = data.name;
                    priceInput.value = data.price;
                    if (stockInput && typeof data.stock !== 'undefined') {
                        stockInput.value = data.stock;
                    }

                    infoHint.textContent = 'Đã tìm thấy sản phẩm. Thông tin đã được tự động điền, bạn có thể chỉnh sửa nếu cần.';
                    infoHint.classList.remove('text-red-500');
                    infoHint.classList.add('text-green-600');
                } else {
                    infoHint.textContent = 'Không đọc được thông tin sản phẩm. Vui lòng nhập tên và giá thủ công.';
                    infoHint.classList.remove('text-green-600');
                    infoHint.classList.add('text-red-500');
                }
            } else if (response.status === 404) {
                infoHint.textContent = 'Mã vạch này chưa có trong hệ thống. Vui lòng nhập thông tin sản phẩm mới.';
                infoHint.classList.remove('text-red-500');
                infoHint.classList.add('text-green-600');

                nameInput.value = '';
                priceInput.value = '';
                if (stockInput) {
                    stockInput.value = 0;
                }
            } else {
                infoHint.textContent = 'Có lỗi khi kiểm tra mã vạch. Thử lại hoặc nhập thông tin thủ công.';
                infoHint.classList.remove('text-green-600');
                infoHint.classList.add('text-red-500');
            }
        } catch (error) {
            console.error('Error fetching product by barcode:', error);
            infoHint.textContent = 'Không kết nối được tới server. Vui lòng kiểm tra mạng hoặc thử lại sau.';
            infoHint.classList.remove('text-green-600');
            infoHint.classList.add('text-red-500');
        }
    }

    // Poll API để nhận barcode mới nhất do ĐIỆN THOẠI gửi lên
    let lastScannedId = null;

    async function pollLatestScannedBarcode() {
        try {
            const response = await fetch('/api/scanned-barcodes/latest');

            if (response.status === 204) {
                return; // chưa có dữ liệu nào
            }

            if (!response.ok) {
                console.error('Lỗi khi lấy barcode mới nhất');
                return;
            }

            const data = await response.json();
            if (!data || !data.id || !data.barcode) return;

            // Chỉ xử lý khi có barcode mới (id khác lần trước)
            if (lastScannedId !== data.id) {
                lastScannedId = data.id;

                // Gán barcode vào ô nhập trên form PC
                barcodeInput.value = data.barcode;

                infoHint.textContent = `Đã nhận mã vạch từ điện thoại: ${data.barcode}`;
                infoHint.classList.remove('text-red-500', 'text-gray-500');
                infoHint.classList.add('text-green-600');

                // Tự động tra thông tin sản phẩm nếu đã tồn tại trong DB
                fetchProductByBarcode(data.barcode);
            }
        } catch (error) {
            console.error('Lỗi poll barcode từ server:', error);
        }
    }

    // Poll mỗi 1 giây
    setInterval(pollLatestScannedBarcode, 1000);
});
</script>
@endpush
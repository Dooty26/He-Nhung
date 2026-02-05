@extends('layouts.app')

@section('title', 'Lịch sử bán hàng')

@section('content')
<div class="bg-white shadow-md rounded-lg p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">📊 Lịch sử bán hàng</h1>

    <!-- Thống kê tổng quan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Tổng doanh thu</p>
                    <p class="text-3xl font-bold mt-1" id="totalRevenue">{{ number_format($totalRevenue) }}đ</p>
                </div>
                <div class="text-5xl opacity-80">💰</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Tổng số đơn hàng</p>
                    <p class="text-3xl font-bold mt-1" id="totalOrders">{{ $totalOrders }}</p>
                </div>
                <div class="text-5xl opacity-80">🛒</div>
            </div>
        </div>
    </div>

    <!-- Form lọc theo thời gian -->
    <form method="GET" action="{{ route('product_scans.index') }}" class="mb-6">
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Từ ngày:</label>
                    <input type="date" name="from_date" value="{{ $fromDate ?? '' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Đến ngày:</label>
                    <input type="date" name="to_date" value="{{ $toDate ?? '' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        🔍 Lọc
                    </button>
                </div>

                <div class="flex items-end">
                    @if($fromDate || $toDate)
                        <a href="{{ route('product_scans.index') }}" 
                           class="w-full bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500 transition text-center">
                            ✖ Xóa lọc
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>

    <!-- Hiển thị khoảng thời gian đang lọc -->
    @if($fromDate || $toDate)
        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg mb-4">
            <strong>Đang lọc:</strong>
            @if($fromDate && $toDate)
                Từ {{ \Carbon\Carbon::parse($fromDate)->format('d/m/Y') }} 
                đến {{ \Carbon\Carbon::parse($toDate)->format('d/m/Y') }}
            @elseif($fromDate)
                Từ {{ \Carbon\Carbon::parse($fromDate)->format('d/m/Y') }} đến nay
            @else
                Đến {{ \Carbon\Carbon::parse($toDate)->format('d/m/Y') }}
            @endif
        </div>
    @endif

    <!-- Danh sách đơn hàng -->
    <div id="ordersList" class="space-y-4">
        @if($orders->isEmpty())
            <div class="text-center py-12">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-500 text-lg">
                    @if($fromDate || $toDate)
                        Không có đơn hàng nào trong khoảng thời gian này.
                    @else
                        Chưa có đơn hàng nào.
                    @endif
                </p>
            </div>
        @else
            @foreach($orders as $order)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition order-item" data-order-id="{{ $order->id }}">
                    <!-- Header đơn hàng (chỉ mã + giá trị) -->
                    <div class="flex justify-between items-center mb-3 pb-3 border-b border-gray-200">
                        <div>
                            <span class="text-2xl font-bold text-gray-500">Đơn hàng #{{ $order->id }}</span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500 ">Tổng tiền</p>
                            <p class="text-2xl font-bold text-green-600">
                                {{ number_format($order->total_amount) }}đ
                            </p>
                            <button type="button"
                                    class="mt-2 bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 view-details-btn"
                                    data-order-id="{{ $order->id }}">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>

                    <!-- Chi tiết sản phẩm (chỉ dùng làm nguồn dữ liệu cho popup) -->
                    <div class="order-details space-y-2 mt-3 hidden">
                        <div class="mb-2 text-xs text-gray-500 flex justify-between items-center px-3">
                            <span>Thời gian: {{ $order->created_at->format('d/m/Y H:i:s') }}</span>
                        </div>
                        <div class="grid grid-cols-12 text-xs font-semibold text-gray-500 px-3 py-2 bg-gray-100 rounded">
                            <div class="col-span-6">Sản phẩm</div>
                            <div class="col-span-2 text-right">SL</div>
                            <div class="col-span-2 text-right">Đơn giá</div>
                            <div class="col-span-2 text-right">Thành tiền</div>
                        </div>
                        @foreach($order->orderItems as $item)
                            <div class="grid grid-cols-12 items-center py-2 px-3 bg-white border-b border-gray-100 last:border-b-0">
                                <div class="col-span-6">
                                    <p class="font-semibold text-gray-800">{{ $item->product->name }}</p>
                                    <p class="text-xs text-gray-500 mt-1">Mã: {{ $item->product->barcode }}</p>
                                </div>
                                <div class="col-span-2 text-right text-sm text-gray-600">
                                    {{ $item->qty }}
                                </div>
                                <div class="col-span-2 text-right text-sm text-gray-600">
                                    {{ number_format($item->unit_price) }}đ
                                </div>
                                <div class="col-span-2 text-right font-bold text-gray-800">
                                    {{ number_format($item->total) }}đ
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Phân trang -->
    @if(!$orders->isEmpty())
        <div class="mt-6">
            {{ $orders->appends(['from_date' => $fromDate, 'to_date' => $toDate])->links() }}
        </div>
    @endif
</div>
<!-- Popup chi tiết đơn hàng -->
<div id="orderDetailModal" class="fixed inset-0 bg-gray bg-opacity-60 backdrop-blur-sm flex items-center justify-center z-10 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-3xl w-full mx-4">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Chi tiết đơn hàng <span id="modalOrderId" class="font-mono"></span></h2>
                <p id="modalOrderTime" class="text-sm text-gray-500 mt-1"></p>
            </div>
            <div class="flex items-center gap-3">
                <a id="downloadInvoiceBtn" href="#" class="text-sm px-3 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-300">Tải hóa đơn</a>
                <button id="closeOrderModal" class="text-gray-500 hover:text-gray-700 text-2xl font-bold leading-none">&times;</button>
            </div>
        </div>
        <div class="px-6 py-4">
                <div id="orderDetailContent" class="max-h-[60vh] overflow-y-auto space-y-2"></div>
                <div id="modalOrderTotal" class="text-right text-lg text-green-600 mt-3 mr-6"></div>
            </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let lastOrderId = {{ $orders->first()->id ?? 0 }};

// Lấy đơn hàng mới
async function fetchNewOrders() {
    try {
        const response = await fetch(`/api/orders/latest?last_id=${lastOrderId}`);
        const data = await response.json();
        
        if (data.orders && data.orders.length > 0) {
            // Thêm đơn hàng mới vào đầu danh sách
            const ordersList = document.getElementById('ordersList');
            
            // Xóa thông báo "chưa có đơn hàng" nếu có
            const emptyMessage = ordersList.querySelector('.text-center');
            if (emptyMessage) {
                emptyMessage.remove();
            }
            
            data.orders.reverse().forEach(order => {
                const orderHtml = createOrderHtml(order);
                ordersList.insertAdjacentHTML('afterbegin', orderHtml);
                
                // Highlight đơn mới
                const newOrder = ordersList.querySelector(`[data-order-id="${order.id}"]`);
                newOrder.classList.add('bg-green-50', 'border-green-300');
                setTimeout(() => {
                    newOrder.classList.remove('bg-green-50', 'border-green-300');
                }, 3000);
                
                lastOrderId = Math.max(lastOrderId, order.id);
            });
            
            // Cập nhật thống kê
            updateStatistics(data.orders);
            
            // Hiển thị thông báo
            showNotification(`Hoàn thành ${data.orders.length} đơn hàng mới!`);
        }
    } catch (error) {
        console.error('Error fetching orders:', error);
    }
}

// Tạo HTML cho đơn hàng
function createOrderHtml(order) {
    const itemsHtml = order.items.map(item => `
        <div class="grid grid-cols-12 items-center py-2 px-3 bg-white border-b border-gray-100 last:border-b-0">
            <div class="col-span-6">
                <p class="font-semibold text-gray-800">${item.product_name}</p>
                <p class="text-xs text-gray-500 mt-1">Mã: ${item.barcode}</p>
            </div>
            <div class="col-span-2 text-right text-sm text-gray-600">${item.qty}</div>
            <div class="col-span-2 text-right text-sm text-gray-600">${formatNumber(item.unit_price)}đ</div>
            <div class="col-span-2 text-right font-bold text-gray-800">${formatNumber(item.total)}đ</div>
        </div>
    `).join('');

    return `
        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition order-item" data-order-id="${order.id}">
            <div class="flex justify-between items-center mb-3 pb-3 border-b border-gray-200">
                <div>
                    <span class="text-sm font-bold text-gray-500">Đơn hàng #${order.id}</span>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Tổng tiền</p>
                    <p class="text-2xl font-bold text-green-600">${formatNumber(order.total_amount)}đ</p>
                    <button type="button"
                            class="mt-2 bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 view-details-btn"
                            data-order-id="${order.id}">
                        Xem chi tiết
                    </button>
                </div>
            </div>
            <div class="order-details space-y-2 mt-3 hidden">
                <div class="mb-2 text-xs text-gray-500 flex justify-between items-center px-3">
                    <span>Thời gian: ${order.created_at}</span>
                </div>
                <div class="grid grid-cols-12 text-xs font-semibold text-gray-500 px-3 py-2 bg-gray-100 rounded">
                    <div class="col-span-6">Sản phẩm</div>
                    <div class="col-span-2 text-right">SL</div>
                    <div class="col-span-2 text-right">Đơn giá</div>
                    <div class="col-span-2 text-right">Thành tiền</div>
                </div>
                ${itemsHtml}
            </div>
        </div>
    `;
}

// Cập nhật thống kê
function updateStatistics(orders) {
    const totalRevenueEl = document.getElementById('totalRevenue');
    const totalOrdersEl = document.getElementById('totalOrders');
    
    if (totalRevenueEl && totalOrdersEl) {
        const currentRevenue = parseInt(totalRevenueEl.textContent.replace(/[^\d]/g, ''));
        const currentOrders = parseInt(totalOrdersEl.textContent);
        
        const newRevenue = orders.reduce((sum, order) => sum + order.total_amount, 0);
        
        totalRevenueEl.textContent = formatNumber(currentRevenue + newRevenue) + 'đ';
        totalOrdersEl.textContent = currentOrders + orders.length;
    }
}

// Format số
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Hiển thị thông báo
function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'fixed top-20 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-bounce';
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
// Popup xem chi tiết đơn hàng
const orderDetailModal = document.getElementById('orderDetailModal');
const modalOrderIdEl = document.getElementById('modalOrderId');
const modalOrderTimeEl = document.getElementById('modalOrderTime');
const modalOrderTotalEl = document.getElementById('modalOrderTotal');
const modalContentEl = document.getElementById('orderDetailContent');
const closeOrderModalBtn = document.getElementById('closeOrderModal');
const downloadInvoiceBtn = document.getElementById('downloadInvoiceBtn');

function openOrderModal(orderItem) {
    if (!orderDetailModal || !orderItem) return;

    const orderId = orderItem.getAttribute('data-order-id') || '';
    const totalEl = orderItem.querySelector('.text-2xl.font-bold.text-green-600');
    const details = orderItem.querySelector('.order-details');
    const timeSpan = details ? details.querySelector('span') : null;

    if (modalOrderIdEl) {
        modalOrderIdEl.textContent = `#${orderId}`;
    }
    if (downloadInvoiceBtn && orderId) {
        downloadInvoiceBtn.href = `/orders/${orderId}/invoice`;
    }
    if (modalOrderTimeEl) {
        modalOrderTimeEl.textContent = timeSpan ? timeSpan.textContent.trim() : '';
    }
    if (modalOrderTotalEl) {
        const amountText = totalEl ? totalEl.textContent.trim() : '';
        modalOrderTotalEl.innerHTML = amountText ? '<span class="font-semibold">Tổng tiền:</span> <span class="text-2xl font-bold ml-2">' + amountText + '</span>' : '';
    }
    if (modalContentEl && details) {
        // Chỉ lấy phần bảng sản phẩm (bỏ dòng thời gian vì đã hiển thị phía trên)
        const detailClone = details.cloneNode(true);
        const firstRow = detailClone.querySelector('div');
        if (firstRow) {
            firstRow.remove();
        }
        modalContentEl.innerHTML = detailClone.innerHTML;
    }

    orderDetailModal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeOrderModal() {
    if (!orderDetailModal) return;
    orderDetailModal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

// Mở popup khi click "Xem chi tiết"
document.addEventListener('click', function (event) {
    const button = event.target.closest('.view-details-btn');
    if (!button) return;

    const orderItem = button.closest('.order-item');
    if (!orderItem) return;

    openOrderModal(orderItem);
});

// Đóng popup khi click nút đóng hoặc click ra ngoài
if (closeOrderModalBtn) {
    closeOrderModalBtn.addEventListener('click', closeOrderModal);
}

if (orderDetailModal) {
    orderDetailModal.addEventListener('click', function (event) {
        if (event.target === orderDetailModal) {
            closeOrderModal();
        }
    });
}

// Bắt đầu auto-refresh (3 giây)
const refreshInterval = setInterval(fetchNewOrders, 3000);

// Dừng khi rời trang
window.addEventListener('beforeunload', () => {
    clearInterval(refreshInterval);
});
</script>
@endpush
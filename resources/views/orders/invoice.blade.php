<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn #{{ $order->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto bg-white p-6 shadow rounded">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">HÓA ĐƠN BÁN HÀNG</h1>
            <p class="text-sm text-gray-500">
                Mã hóa đơn: #{{ $order->id }}
            </p>
            <p class="text-sm text-gray-500">
                Ngày: {{ $order->created_at->format('d/m/Y H:i') }}
            </p>
        </div>

        <button onclick="window.print()"
                class="no-print bg-blue-600 text-white px-4 py-2 rounded">
            🖨 In hóa đơn
        </button>
    </div>

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2 text-left">Sản phẩm</th>
                <th class="border p-2 text-right">SL</th>
                <th class="border p-2 text-right">Đơn giá</th>
                <th class="border p-2 text-right">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
                <tr>
                    <td class="border p-2">
                        {{ $item->product->name }} <br>
                        <span class="text-xs text-gray-500">
                            Mã: {{ $item->product->barcode }}
                        </span>
                    </td>
                    <td class="border p-2 text-right">{{ $item->qty }}</td>
                    <td class="border p-2 text-right">
                        {{ number_format($item->unit_price) }}đ
                    </td>
                    <td class="border p-2 text-right font-semibold">
                        {{ number_format($item->total) }}đ
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-right mt-4">
        <p class="text-lg">
            <strong>Tổng tiền:</strong>
            <span class="text-xl text-green-600 font-bold">
                {{ number_format($order->total_amount) }}đ
            </span>
        </p>
    </div>
</div>

</body>
</html>

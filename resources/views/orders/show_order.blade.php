@extends('layouts.app')

@section('title', 'Hóa đơn #' . $order->id)

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 shadow">
    <h1 class="text-2xl font-bold mb-4">🧾 Hóa đơn #{{ $order->id }}</h1>

    <p><strong>Thời gian:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100">
                <th>SP</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td class="text-center">{{ $item->qty }}</td>
                <td class="text-right">{{ number_format($item->unit_price) }}</td>
                <td class="text-right">{{ number_format($item->total) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="text-right font-bold mt-4">
        Tổng cộng: {{ number_format($order->total_amount) }} đ
    </p>

    <div class="mt-4 space-x-2">
        <a href="{{ route('orders.show', $order) }}" target="_blank"
           class="inline-block bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            🔍 Xem hóa đơn
        </a>

        <a href="{{ route('orders.invoice', $order) }}"
           class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            ⬇ Tải hóa đơn TXT
        </a>
    </div>
</div>
@endsection

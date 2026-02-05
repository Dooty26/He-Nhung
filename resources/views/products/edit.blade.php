
@extends('layouts.app')

@section('title', 'Chỉnh sửa sản phẩm')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">✏️ Chỉnh sửa sản phẩm</h1>

    <form method="POST" action="{{ route('products.update', $product->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Mã vạch -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Mã vạch:</label>
            <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('barcode')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tên sản phẩm -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Tên sản phẩm:</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Giá -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Giá bán (VNĐ):</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Số lượng tồn kho -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Số lượng tồn kho:</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('stock')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nút submit -->
        <div class="flex justify-between items-center">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                💾 Cập nhật
            </button>
            <a href="{{ route('products.index') }}"
               class="text-blue-600 hover:underline">
                ← Quay lại danh sách
            </a>
        </div>
    </form>
</div>
@endsection
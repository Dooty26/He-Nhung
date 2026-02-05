<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('barcode')->unique();      // mã vạch
            $table->string('name');                   // tên SP
            $table->unsignedInteger('price');         // giá bán hiện tại
            $table->unsignedInteger('stock')->default(0); // tồn kho (nếu cần)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

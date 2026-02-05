<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Nếu chưa có sản phẩm thì tạo trước
        if (Product::count() == 0) {
            Product::insert([
                ['name' => 'Coca Cola', 'price' => 10000, 'stock' => 50],
                ['name' => 'Pepsi', 'price' => 9000, 'stock' => 40],
                ['name' => 'Bánh mì', 'price' => 15000, 'stock' => 30],
            ]);
        }

        $products = Product::all();

        // Tạo 5 đơn hàng giả
        for ($i = 0; $i < 5; $i++) {

            $order = Order::create([
                'total_price' => 0,
                'created_at' => Carbon::now()->subDays(rand(0, 7)),
            ]);

            $total = 0;

            // Mỗi đơn có 1–3 sản phẩm
            foreach ($products->random(rand(1, 3)) as $product) {
                $qty = rand(1, 3);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $product->price,
                ]);

                $total += $qty * $product->price;
            }

            $order->update([
                'total_price' => $total
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'items'           => 'required|array|min:1',
            'items.*.barcode' => 'required|string',
            'items.*.qty'     => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($data) {
            $totalAmount   = 0;
            $itemsToCreate = [];

            foreach ($data['items'] as $item) {
                $product = Product::where('barcode', $item['barcode'])->firstOrFail();
                
                // KIỂM TRA TỒN KHO
                if ($product->stock < $item['qty']) {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Sản phẩm {$product->name} không đủ hàng. Còn {$product->stock}, yêu cầu {$item['qty']}"
                    ], 400);
                }
                
                $unitPrice = $product->price;
                $total     = $unitPrice * $item['qty'];

                $totalAmount += $total;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'qty'        => $item['qty'],
                    'unit_price' => $unitPrice,
                    'total'      => $total,
                ];
                
                // GIẢM STOCK
                $product->decrement('stock', $item['qty']);
            }

            $order = Order::create([
                'total_amount' => $totalAmount,
            ]);

            foreach ($itemsToCreate as $row) {
                $row['order_id'] = $order->id;
                OrderItem::create($row);
            }

            // Sau khi tạo đơn thành công, sinh file hóa đơn lưu trên ổ D
            $this->saveInvoiceToDisk($order);

            return response()->json([
                'status' => 'ok',
                'order_id' => $order->id,
                'total_amount' => $totalAmount
            ]);
        });
    }

    // API lấy đơn hàng mới nhất
    public function latest(Request $request)
    {
        $lastOrderId = $request->input('last_id', 0);

        $orders = Order::with('orderItems.product')
            ->where('id', '>', $lastOrderId)
            ->latest()
            ->limit(10)
            ->get();

        return response()->json([
            'orders' => $orders->map(function($order) {
                return [
                    'id' => $order->id,
                    'total_amount' => $order->total_amount,
                    'created_at' => $order->created_at->format('d/m/Y H:i:s'),
                    'items' => $order->orderItems->map(function($item) {
                        return [
                            'product_name' => $item->product->name,
                            'barcode' => $item->product->barcode,
                            'qty' => $item->qty,
                            'unit_price' => $item->unit_price,
                            'total' => $item->total,
                        ];
                    })
                ];
            })
        ]);
    }

    // Tạo nội dung hóa đơn dạng text (dùng chung cho lưu file / tải về)
    protected function buildInvoiceText(Order $order): string
    {
        $order->loadMissing('orderItems.product');

        $lines   = [];
        $lines[] = '===== HOA DON BAN HANG =====';
        $lines[] = 'Ma don hang: #' . $order->id;
        $lines[] = 'Thoi gian  : ' . $order->created_at->format('d/m/Y H:i:s');
        $lines[] = '';
        $lines[] = 'STT  Ten san pham                 SL   Don gia    Thanh tien';
        $lines[] = '-------------------------------------------------------------';

        $index = 1;
        foreach ($order->orderItems as $item) {
            $name  = $item->product->name;
            $qty   = $item->qty;
            $price = $item->unit_price;
            $total = $item->total;

            $lines[] = sprintf(
                '%-4d %-28s %-4d %-10s %-10s',
                $index++,
                mb_strimwidth($name, 0, 28, '...', 'UTF-8'),
                $qty,
                number_format($price),
                number_format($total)
            );
        }

        $lines[] = '-------------------------------------------------------------';
        $lines[] = 'TONG CONG: ' . number_format($order->total_amount) . ' VND';
        $lines[] = '';
        $lines[] = 'Cam on quy khach!';

        return implode("\r\n", $lines) . "\r\n";
    }

    // Lưu file hóa đơn .txt trực tiếp vào thư mục D:\Do\HeNhung\GK\hoa don
    protected function saveInvoiceToDisk(Order $order): void
    {
        $content  = $this->buildInvoiceText($order);

        // Đường dẫn thư mục chứa hóa đơn (1 cấp trên thư mục project: ...\GK\hoa don)
        $directory = base_path('..' . DIRECTORY_SEPARATOR . 'hoa don');

        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $fileName = 'invoice_order_' . $order->id . '_' . now()->format('Ymd_His') . '.txt';
        $filePath = $directory . DIRECTORY_SEPARATOR . $fileName;

        File::put($filePath, $content);
    }

    // Vẫn giữ endpoint tải hóa đơn về nếu cần
    // public function invoice(Order $order)
    // {
    //     $content  = $this->buildInvoiceText($order);
    //     $fileName = 'invoice_order_' . $order->id . '.txt';

    //     return response($content, 200, [
    //         'Content-Type'        => 'text/plain; charset=UTF-8',
    //         'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
    //     ]);
    // }
    public function show(Order $order)
{
    $order->load('orderItems.product');
    return view('orders.show', compact('order'));
}

public function invoice(Order $order)
{
    $order->load('orderItems.product');

    return view('orders.invoice', compact('order'));
}

}

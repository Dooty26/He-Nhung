<?php

namespace App\Http\Controllers;

use App\Models\ScannedBarcode;
use Illuminate\Http\Request;

class ScannedBarcodeController extends Controller
{
    // Điện thoại/postman gửi barcode lên đây
    public function store(Request $request)
    {
        $data = $request->validate([
            'barcode' => 'required|string|max:255',
        ]);

        $record = ScannedBarcode::create([
            'barcode' => $data['barcode'],
        ]);

        return response()->json([
            'id' => $record->id,
            'barcode' => $record->barcode,
            'created_at' => $record->created_at,
        ], 201);
    }

    // Máy tính poll barcode mới nhất
    public function latest()
    {
        $record = ScannedBarcode::latest()->first();

        if (! $record) {
            return response()->json(null, 204);
        }

        return response()->json([
            'id' => $record->id,
            'barcode' => $record->barcode,
            'created_at' => $record->created_at,
        ]);
    }
}

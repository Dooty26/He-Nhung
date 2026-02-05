<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class ExportProducts extends Command
{
    protected $signature = 'products:export';
    protected $description = 'Export products to products.txt for ESP32';

    public function handle(): int
    {
        $path = storage_path('app/products.txt');
        $this->info("Exporting products to: {$path}");

        $fp = fopen($path, 'w');
        if (! $fp) {
            $this->error('Cannot open file for writing');
            return self::FAILURE;
        }

        Product::select('barcode', 'name', 'price')
            ->orderBy('id')
            ->chunk(500, function ($products) use ($fp) {
                foreach ($products as $p) {
                    $line = json_encode([
                        'barcode' => $p->barcode,
                        'name'    => $p->name,
                        'price'   => (int) $p->price,
                    ], JSON_UNESCAPED_UNICODE);

                    fwrite($fp, $line . PHP_EOL);
                }
            });

        fclose($fp);

        $this->info('Done.');
        return self::SUCCESS;
    }
}
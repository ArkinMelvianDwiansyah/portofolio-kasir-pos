<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessProductImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $rows;
    protected int $storeId;
    protected int $userId;

    public function __construct(array $rows, int $storeId, int $userId)
    {
        $this->rows = $rows;
        $this->storeId = $storeId;
        $this->userId = $userId;
    }

    public function handle(): void
    {
        DB::transaction(function () {
            foreach ($this->rows as $row) {
                // Upsert Product by SKU
                $product = Product::updateOrCreate(
                    ['sku' => $row['sku']],
                    [
                        'name' => $row['name'],
                        'barcode' => $row['barcode'] ?? null,
                        'buy_price' => $row['buy_price'],
                        'sell_price' => $row['sell_price'],
                        'category_id' => $row['category_id'] ?? null,
                        'unit_id' => $row['unit_id'] ?? 1,
                        'min_stock' => $row['min_stock'] ?? 0,
                    ]
                );

                // Daftarkan ke tabel product_stock secara otomatis (Cache Real-time)
                ProductStock::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'store_id' => $this->storeId,
                    ],
                    [
                        'qty' => 0, // Nilai default 0, Opname akan mengisi stok asli
                    ]
                );
            }
        });

        Log::info("Job Impor Produk Berhasil: " . count($this->rows) . " baris diproses.");
    }
}

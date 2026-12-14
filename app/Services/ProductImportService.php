<?php

namespace App\Services;

use App\Jobs\ProcessProductImportJob;
use Illuminate\Support\Facades\Log;

class ProductImportService
{
    /**
     * Menerima array besar dari file Excel dan memecahnya (chunking)
     * sebelum dilempar ke Queue Job agar tidak memberatkan RAM/Server
     */
    public function dispatchImport(array $rows, int $storeId, int $userId): void
    {
        // Pecah menjadi kelompok isi 500 produk
        $chunks = array_chunk($rows, 500);

        foreach ($chunks as $index => $chunk) {
            // Lempar ke Queue Worker
            ProcessProductImportJob::dispatch($chunk, $storeId, $userId)
                ->onQueue('imports')
                ->delay(now()->addSeconds($index * 2)); // Kasih jeda waktu antar chunk
        }

        Log::info("Dispatched " . count($chunks) . " import jobs untuk Store ID: {$storeId}");
    }
}

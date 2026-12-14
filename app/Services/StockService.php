<?php

namespace App\Services;

use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Exception;

class StockService
{
    /**
     * Increment or decrement stock atomically.
     * Digunakan untuk Adjustments, Opnames, dan Pembelian Barang (Purchases)
     */
    public function adjustStock(int $storeId, int $productId, string $movementType, int $qty, string $referenceType, int $referenceId): void
    {
        DB::transaction(function () use ($storeId, $productId, $movementType, $qty, $referenceType, $referenceId) {
            
            if ($movementType === 'in') {
                DB::table('product_stock')
                    ->where('store_id', $storeId)
                    ->where('product_id', $productId)
                    ->increment('qty', $qty);
            } else {
                $updated = DB::table('product_stock')
                    ->where('store_id', $storeId)
                    ->where('product_id', $productId)
                    ->where('qty', '>=', $qty)
                    ->decrement('qty', $qty);

                if (!$updated) {
                    throw new Exception("Gagal mengurangi stok: Stok tidak mencukupi untuk Product ID {$productId}");
                }
            }

            $balanceAfter = DB::table('product_stock')
                ->where('store_id', $storeId)
                ->where('product_id', $productId)
                ->value('qty');

            // Simpan ke Ledger
            StockMovement::create([
                'store_id' => $storeId,
                'product_id' => $productId,
                'movement_type' => $movementType,
                'qty' => $qty,
                'balance_after' => $balanceAfter,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
            ]);
        });
    }
}

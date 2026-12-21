<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class PurchaseService
{
    public function generatePurchaseNumber(int $storeId): string
    {
        $prefix = 'PO-' . $storeId . '-' . now()->format('ymd') . '-';
        $latest = Purchase::where('purchase_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('purchase_number');

        $nextSeq = 1;
        if ($latest) {
            $parts = explode('-', $latest);
            $lastNum = (int) end($parts);
            $nextSeq = $lastNum + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Create a Purchase Order (Draft) and optionally receive it immediately into stock.
     *
     * @param array{
     *     supplier_id?: int|null,
     *     notes?: string|null,
     *     update_product_buy_price?: bool,
     *     items: array<int, array{product_id: int, qty: float|int|string, purchase_unit?: string, buy_price: float|int|string}>
     * } $data
     */
    public function createPurchase(array $data, int $userId, int $storeId, bool $receiveImmediately = false): Purchase
    {
        $itemsPayload = $data['items'] ?? [];
        if (empty($itemsPayload)) {
            throw new InvalidArgumentException('Minimal satu item produk harus dimasukkan ke Purchase Order.');
        }

        return DB::transaction(function () use ($data, $itemsPayload, $userId, $storeId, $receiveImmediately) {
            $productIds = collect($itemsPayload)->pluck('product_id')->unique()->values();
            $products = Product::with(['unit', 'altUnit'])
                ->whereIn('id', $productIds)
                ->get()
                ->keyBy('id');

            $preparedItems = [];
            $grandTotal = 0;

            foreach ($itemsPayload as $row) {
                $product = $products->get((int) $row['product_id']);
                if (! $product) {
                    throw new InvalidArgumentException('Produk yang dipilih tidak ditemukan.');
                }

                $qty = round((float) $row['qty'], 3);
                if ($qty <= 0) {
                    throw new InvalidArgumentException("Jumlah beli untuk {$product->name} harus lebih dari 0.");
                }

                $purchaseUnit = ($row['purchase_unit'] ?? 'base') === 'alt' ? 'alt' : 'base';
                $conversionRate = 1.0;

                if ($purchaseUnit === 'alt') {
                    if (! $product->is_multi_unit || (float) $product->conversion_rate <= 0) {
                        throw new InvalidArgumentException("Produk {$product->name} tidak mendukung satuan grosir.");
                    }
                    $conversionRate = (float) $product->conversion_rate;
                }

                $buyPrice = (int) round((float) $row['buy_price']);
                if ($buyPrice < 0) {
                    throw new InvalidArgumentException("Harga beli untuk {$product->name} tidak boleh negatif.");
                }

                $baseQty = round($qty * $conversionRate, 3);
                $subtotal = (int) round($qty * $buyPrice);
                $grandTotal += $subtotal;

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'purchase_unit' => $purchaseUnit,
                    'base_qty' => $baseQty,
                    'buy_price' => $buyPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $purchase = Purchase::create([
                'supplier_id' => $data['supplier_id'] ?? null,
                'user_id' => $userId,
                'store_id' => $storeId,
                'purchase_number' => $this->generatePurchaseNumber($storeId),
                'total' => $grandTotal,
                'grand_total' => $grandTotal,
                'notes' => $data['notes'] ?? null,
                'update_product_buy_price' => (bool) ($data['update_product_buy_price'] ?? true),
                'status' => Purchase::STATUS_DRAFT,
            ]);

            foreach ($preparedItems as $itemData) {
                $purchase->items()->create($itemData);
            }

            ActivityLogger::log(
                'purchase.create',
                "Membuat Purchase Order {$purchase->purchase_number} (" . count($preparedItems) . ' item, Rp ' . number_format($grandTotal, 0, ',', '.') . ')',
                $purchase,
                null,
                [
                    'purchase_number' => $purchase->purchase_number,
                    'supplier_id' => $purchase->supplier_id,
                    'grand_total' => $grandTotal,
                    'item_count' => count($preparedItems),
                    'receive_immediately' => $receiveImmediately,
                ],
                $userId
            );

            if ($receiveImmediately) {
                $purchase = $this->receivePurchase($purchase, $userId);
            }

            return $purchase->fresh(['supplier', 'user', 'items.product.unit', 'items.product.altUnit']);
        });
    }

    /**
     * Atomically receive a Draft Purchase Order, increment product stocks, write StockMovement ledger,
     * and optionally synchronize product HPP (buy_price / alt_buy_price).
     */
    public function receivePurchase(Purchase $purchase, int $userId): Purchase
    {
        return DB::transaction(function () use ($purchase, $userId) {
            $locked = Purchase::where('id', $purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== Purchase::STATUS_DRAFT) {
                throw new RuntimeException('Purchase Order ini sudah diterima atau dibatalkan.');
            }

            $items = $locked->items()
                ->with(['product.unit', 'product.altUnit'])
                ->orderBy('product_id')
                ->get();

            if ($items->isEmpty()) {
                throw new RuntimeException('Purchase Order tidak memiliki item untuk diterima.');
            }

            foreach ($items as $item) {
                $stock = ProductStock::where('store_id', $locked->store_id)
                    ->where('product_id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (! $stock) {
                    $stock = ProductStock::create([
                        'store_id' => $locked->store_id,
                        'product_id' => $item->product_id,
                        'qty' => 0,
                    ]);
                }

                $addedBaseQty = (float) $item->base_qty;
                DB::table('product_stock')
                    ->where('id', $stock->id)
                    ->increment('qty', $addedBaseQty);

                $balanceAfter = (float) DB::table('product_stock')
                    ->where('id', $stock->id)
                    ->value('qty');

                $stock->touch();

                StockMovement::create([
                    'store_id' => $locked->store_id,
                    'product_id' => $item->product_id,
                    'movement_type' => 'in',
                    'qty' => $addedBaseQty,
                    'balance_after' => $balanceAfter,
                    'reference_type' => PurchaseItem::class,
                    'reference_id' => $item->id,
                ]);

                if ($locked->update_product_buy_price && $item->product) {
                    $product = $item->product;
                    $itemBuyPrice = (float) $item->buy_price;
                    $conversionRate = (float) $product->conversion_rate;

                    if ($item->purchase_unit === 'alt' && $product->is_multi_unit && $conversionRate > 0) {
                        $product->alt_buy_price = (int) round($itemBuyPrice);
                        $product->buy_price = (int) round($itemBuyPrice / $conversionRate);
                    } else {
                        $product->buy_price = (int) round($itemBuyPrice);
                        if ($product->is_multi_unit && $conversionRate > 0) {
                            $product->alt_buy_price = (int) round($itemBuyPrice * $conversionRate);
                        }
                    }

                    $product->save();
                } elseif ($item->product) {
                    $item->product->touch();
                }
            }

            $locked->status = Purchase::STATUS_COMPLETED;
            $locked->received_at = now();
            $locked->save();

            ActivityLogger::log(
                'purchase.receive',
                "Menerima barang Purchase Order {$locked->purchase_number} (" . $items->count() . ' item masuk stok)',
                $locked,
                ['status' => Purchase::STATUS_DRAFT],
                [
                    'status' => Purchase::STATUS_COMPLETED,
                    'received_at' => $locked->received_at->toDateTimeString(),
                    'update_product_buy_price' => $locked->update_product_buy_price,
                ],
                $userId
            );

            return $locked->fresh(['supplier', 'user', 'items.product.unit', 'items.product.altUnit']);
        });
    }

    /**
     * Cancel a Draft Purchase Order without touching stock.
     */
    public function cancelPurchase(Purchase $purchase, int $userId): Purchase
    {
        return DB::transaction(function () use ($purchase, $userId) {
            $locked = Purchase::where('id', $purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== Purchase::STATUS_DRAFT) {
                throw new RuntimeException('Hanya Purchase Order berstatus Draft yang dapat dibatalkan.');
            }

            $locked->status = Purchase::STATUS_CANCELLED;
            $locked->save();

            ActivityLogger::log(
                'purchase.cancel',
                "Membatalkan Purchase Order {$locked->purchase_number}",
                $locked,
                ['status' => Purchase::STATUS_DRAFT],
                ['status' => Purchase::STATUS_CANCELLED],
                $userId
            );

            return $locked;
        });
    }
}

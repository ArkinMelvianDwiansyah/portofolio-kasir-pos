<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Purchase;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Services\PurchaseService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RetailGrosirDemoSeeder extends Seeder
{
    public function run(): void
    {
        $store = Store::first() ?? Store::create([
            'name' => 'Toko Pusat NUSAINDAH',
            'address' => 'Jl. Pahlawan No. 123, Kota Anda',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        // 1. Kategori Retail & Grosir
        $categoryDefs = [
            'sembako' => ['name' => 'Sembako & Bahan Pokok', 'icon' => 'shopping-bag'],
            'minuman' => ['name' => 'Minuman Kemasan', 'icon' => 'cup-soda'],
            'snack' => ['name' => 'Snack & Biskuit', 'icon' => 'cookie'],
            'rumah-tangga' => ['name' => 'Kebutuhan Rumah Tangga', 'icon' => 'home'],
            'kebersihan' => ['name' => 'Perawatan & Kebersihan', 'icon' => 'sparkles'],
        ];

        $categories = [];
        foreach ($categoryDefs as $key => $def) {
            $categories[$key] = Category::updateOrCreate(
                ['slug' => Str::slug($def['name'])],
                ['name' => $def['name'], 'icon' => $def['icon']]
            );
        }

        // 2. Satuan Eceran & Grosir
        $unitDefs = [
            'pcs' => ['name' => 'Pcs', 'abbreviation' => 'pcs'],
            'kg' => ['name' => 'Kg', 'abbreviation' => 'kg'],
            'botol' => ['name' => 'Botol', 'abbreviation' => 'btl'],
            'bungkus' => ['name' => 'Bungkus', 'abbreviation' => 'bks'],
            'pack' => ['name' => 'Pack', 'abbreviation' => 'pack'],
            'renceng' => ['name' => 'Renceng', 'abbreviation' => 'rcg'],
            'dus' => ['name' => 'Dus', 'abbreviation' => 'dus'],
            'sak' => ['name' => 'Sak', 'abbreviation' => 'sak'],
            'karton' => ['name' => 'Karton', 'abbreviation' => 'krt'],
        ];

        $units = [];
        foreach ($unitDefs as $key => $def) {
            $unit = Unit::whereRaw('LOWER(name) = ?', [strtolower($def['name'])])
                ->orWhereRaw('LOWER(abbreviation) = ?', [strtolower($def['abbreviation'])])
                ->first();

            if (! $unit) {
                $unit = Unit::create([
                    'name' => $def['name'],
                    'abbreviation' => $def['abbreviation'],
                    'is_active' => true,
                ]);
            }

            $units[$key] = $unit;
        }

        // 3. Katalog 12 Produk Retail & Grosir Multi-Satuan
        $productDefs = [
            [
                'sku' => 'GR-001',
                'barcode' => '8991001000011',
                'name' => 'Beras Pandan Wangi Premium',
                'category' => 'sembako',
                'unit' => 'kg',
                'buy_price' => 14500,
                'sell_price' => 16500,
                'is_multi_unit' => true,
                'alt_unit' => 'sak',
                'conversion_rate' => 25,
                'alt_buy_price' => 355000,
                'alt_sell_price' => 395000,
                'min_stock' => 25,
                'stock' => 135,
            ],
            [
                'sku' => 'GR-002',
                'barcode' => '8991001000028',
                'name' => 'Minyak Goreng Kemasan 1L',
                'category' => 'sembako',
                'unit' => 'pcs',
                'buy_price' => 15500,
                'sell_price' => 17500,
                'is_multi_unit' => true,
                'alt_unit' => 'dus',
                'conversion_rate' => 12,
                'alt_buy_price' => 182000,
                'alt_sell_price' => 204000,
                'min_stock' => 24,
                'stock' => 78,
            ],
            [
                'sku' => 'GR-003',
                'barcode' => '8991001000035',
                'name' => 'Gula Pasir Kristal Putih',
                'category' => 'sembako',
                'unit' => 'kg',
                'buy_price' => 15000,
                'sell_price' => 17000,
                'is_multi_unit' => true,
                'alt_unit' => 'sak',
                'conversion_rate' => 50,
                'alt_buy_price' => 735000,
                'alt_sell_price' => 815000,
                'min_stock' => 20,
                'stock' => 62,
            ],
            [
                'sku' => 'GR-004',
                'barcode' => '8991001000042',
                'name' => 'Mie Instan Goreng Original',
                'category' => 'sembako',
                'unit' => 'bungkus',
                'buy_price' => 2750,
                'sell_price' => 3500,
                'is_multi_unit' => true,
                'alt_unit' => 'dus',
                'conversion_rate' => 40,
                'alt_buy_price' => 108000,
                'alt_sell_price' => 124000,
                'min_stock' => 40,
                'stock' => 210,
            ],
            [
                'sku' => 'GR-005',
                'barcode' => '8991001000059',
                'name' => 'Tepung Terigu Serbaguna 1Kg',
                'category' => 'sembako',
                'unit' => 'kg',
                'buy_price' => 11000,
                'sell_price' => 13000,
                'is_multi_unit' => true,
                'alt_unit' => 'dus',
                'conversion_rate' => 12,
                'alt_buy_price' => 129000,
                'alt_sell_price' => 148000,
                'min_stock' => 15,
                'stock' => 12, // Menipis untuk demo alert
            ],
            [
                'sku' => 'GR-006',
                'barcode' => '8991001000066',
                'name' => 'Air Mineral Botol 600ml',
                'category' => 'minuman',
                'unit' => 'botol',
                'buy_price' => 2200,
                'sell_price' => 3500,
                'is_multi_unit' => true,
                'alt_unit' => 'dus',
                'conversion_rate' => 24,
                'alt_buy_price' => 49000,
                'alt_sell_price' => 62000,
                'min_stock' => 24,
                'stock' => 144,
            ],
            [
                'sku' => 'GR-007',
                'barcode' => '8991001000073',
                'name' => 'Teh Melati Kotak 250ml',
                'category' => 'minuman',
                'unit' => 'pcs',
                'buy_price' => 3400,
                'sell_price' => 4500,
                'is_multi_unit' => true,
                'alt_unit' => 'karton',
                'conversion_rate' => 24,
                'alt_buy_price' => 78000,
                'alt_sell_price' => 96000,
                'min_stock' => 24,
                'stock' => 84,
            ],
            [
                'sku' => 'GR-008',
                'barcode' => '8991001000080',
                'name' => 'Kopi Susu Sachet (Renceng isi 10)',
                'category' => 'minuman',
                'unit' => 'renceng',
                'buy_price' => 14000,
                'sell_price' => 16500,
                'is_multi_unit' => true,
                'alt_unit' => 'dus',
                'conversion_rate' => 12,
                'alt_buy_price' => 164000,
                'alt_sell_price' => 188000,
                'min_stock' => 10,
                'stock' => 38,
            ],
            [
                'sku' => 'GR-009',
                'barcode' => '8991001000097',
                'name' => 'Biskuit Kelapa Renyah 300g',
                'category' => 'snack',
                'unit' => 'bungkus',
                'buy_price' => 9500,
                'sell_price' => 12000,
                'is_multi_unit' => true,
                'alt_unit' => 'karton',
                'conversion_rate' => 24,
                'alt_buy_price' => 222000,
                'alt_sell_price' => 264000,
                'min_stock' => 15,
                'stock' => 54,
            ],
            [
                'sku' => 'GR-010',
                'barcode' => '8991001000103',
                'name' => 'Kecap Manis Botol 520ml',
                'category' => 'rumah-tangga',
                'unit' => 'botol',
                'buy_price' => 17500,
                'sell_price' => 21000,
                'is_multi_unit' => true,
                'alt_unit' => 'dus',
                'conversion_rate' => 12,
                'alt_buy_price' => 204000,
                'alt_sell_price' => 240000,
                'min_stock' => 12,
                'stock' => 30,
            ],
            [
                'sku' => 'GR-011',
                'barcode' => '8991001000110',
                'name' => 'Detergen Bubuk Wangi 800g',
                'category' => 'kebersihan',
                'unit' => 'pack',
                'buy_price' => 16500,
                'sell_price' => 19500,
                'is_multi_unit' => true,
                'alt_unit' => 'dus',
                'conversion_rate' => 12,
                'alt_buy_price' => 192000,
                'alt_sell_price' => 222000,
                'min_stock' => 12,
                'stock' => 8, // Menipis untuk demo alert
            ],
            [
                'sku' => 'GR-012',
                'barcode' => '8991001000127',
                'name' => 'Sabun Mandi Cair Refill 450ml',
                'category' => 'kebersihan',
                'unit' => 'pcs',
                'buy_price' => 18000,
                'sell_price' => 22000,
                'is_multi_unit' => false,
                'alt_unit' => null,
                'conversion_rate' => 1,
                'alt_buy_price' => null,
                'alt_sell_price' => null,
                'min_stock' => 10,
                'stock' => 42,
            ],
        ];

        $seededProducts = [];
        foreach ($productDefs as $def) {
            $product = Product::withTrashed()->updateOrCreate(
                ['sku' => $def['sku']],
                [
                    'category_id' => $categories[$def['category']]->id,
                    'unit_id' => $units[$def['unit']]->id,
                    'barcode' => $def['barcode'],
                    'name' => $def['name'],
                    'photo' => null,
                    'buy_price' => $def['buy_price'],
                    'sell_price' => $def['sell_price'],
                    'min_stock' => $def['min_stock'],
                    'is_multi_unit' => $def['is_multi_unit'],
                    'alt_unit_id' => $def['alt_unit'] ? $units[$def['alt_unit']]->id : null,
                    'conversion_rate' => $def['conversion_rate'],
                    'alt_buy_price' => $def['alt_buy_price'],
                    'alt_sell_price' => $def['alt_sell_price'],
                    'deleted_at' => null,
                ]
            );

            ProductStock::firstOrCreate(
                ['store_id' => $store->id, 'product_id' => $product->id],
                ['qty' => $def['stock']]
            );

            $seededProducts[$def['sku']] = $product;
        }

        // 4. Master Supplier Grosir
        $supplierDefs = [
            [
                'name' => 'PT Sumber Makmur Sembako',
                'contact_person' => 'Budi Santoso',
                'phone' => '0812-3456-7801',
                'email' => 'order@sumbermakmur.co.id',
                'address' => 'Kawasan Pergudangan Rungkut Blok C-12, Surabaya',
                'is_active' => true,
            ],
            [
                'name' => 'CV Tirta Distribusi Nusantara',
                'contact_person' => 'Rina Wijaya',
                'phone' => '0813-9988-2211',
                'email' => 'sales@tirtadistribusi.id',
                'address' => 'Jl. Raya Industri No. 45, Sidoarjo',
                'is_active' => true,
            ],
            [
                'name' => 'UD Jaya Abadi Grosir',
                'contact_person' => 'Hendra Gunawan',
                'phone' => '0857-4411-9002',
                'email' => 'udjayaabadi@gmail.com',
                'address' => 'Pasar Induk Grosir Blok A-08, Malang',
                'is_active' => true,
            ],
        ];

        $suppliers = [];
        foreach ($supplierDefs as $idx => $def) {
            $suppliers[$idx] = Supplier::updateOrCreate(
                ['name' => $def['name']],
                $def
            );
        }

        // 5. Contoh Purchase Order (1 Diterima & 1 Draft) — hanya jika belum ada PO di toko
        $owner = User::where('store_id', $store->id)->first() ?? User::first();
        if ($owner && Purchase::where('store_id', $store->id)->doesntExist()) {
            $purchaseService = app(PurchaseService::class);

            // PO #1: Diterima langsung masuk stok & tercatat di Riwayat Stok
            $purchaseService->createPurchase([
                'supplier_id' => $suppliers[0]->id,
                'notes' => 'Restock rutin awal minggu — Beras & Minyak Goreng',
                'update_product_buy_price' => true,
                'items' => [
                    [
                        'product_id' => $seededProducts['GR-001']->id,
                        'qty' => 2,
                        'purchase_unit' => 'alt',
                        'buy_price' => 355000,
                    ],
                    [
                        'product_id' => $seededProducts['GR-002']->id,
                        'qty' => 3,
                        'purchase_unit' => 'alt',
                        'buy_price' => 182000,
                    ],
                ],
            ], $owner->id, $store->id, true);

            // PO #2: Draft (siap diterima saat demo)
            $purchaseService->createPurchase([
                'supplier_id' => $suppliers[1]->id,
                'notes' => 'Order kulakan stok menipis — Tepung & Detergen',
                'update_product_buy_price' => true,
                'items' => [
                    [
                        'product_id' => $seededProducts['GR-005']->id,
                        'qty' => 3,
                        'purchase_unit' => 'alt',
                        'buy_price' => 129000,
                    ],
                    [
                        'product_id' => $seededProducts['GR-011']->id,
                        'qty' => 2,
                        'purchase_unit' => 'alt',
                        'buy_price' => 192000,
                    ],
                ],
            ], $owner->id, $store->id, false);
        }
    }
}

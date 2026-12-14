<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Store;
use App\Models\Unit;
use Illuminate\Support\Str;

class DummyProductSeeder extends Seeder
{
    public function run(): void
    {
        $store = Store::first() ?? Store::create(['name' => 'Toko Pusat NUSAINDAH', 'address' => 'Jl. Merdeka', 'is_active' => true]);
        $unit = Unit::first() ?? Unit::create(['name' => 'Pcs', 'short_name' => 'pcs']);
        
        $categories = [
            'Pakan Ikan' => ['Pelet Lele', 'Pelet Nila', 'Pakan Mas Koki', 'Pakan Koi Premium', 'Cacing Sutra Kering'],
            'Pakan Mamalia' => ['Pakan Kucing Adult', 'Pakan Kucing Kitten', 'Pakan Anjing', 'Pakan Kelinci', 'Pakan Hamster'],
            'Pakan Unggas' => ['Pakan Ayam Pedaging', 'Pakan Ayam Petelur', 'Pakan Burung Kenari', 'Pakan Burung Lovebird', 'Milet Putih'],
            'Alat' => ['Kandang Kucing', 'Akuarium Mini', 'Filter Air Akuarium', 'Tempat Makan Kucing', 'Tali Tuntun Anjing'],
            'Obat' => ['Vitamin Kucing', 'Obat Cacing Kucing', 'Obat Anti Kutu', 'Vitamin Burung', 'Obat Jamur Ikan']
        ];

        $count = 1;
        foreach ($categories as $catName => $baseProducts) {
            $category = Category::firstOrCreate(['name' => $catName], ['slug' => Str::slug($catName)]);
            
            for ($i = 1; $i <= 25; $i++) {
                // Gunakan nama base dan tambahkan varian
                $baseName = $baseProducts[$i % count($baseProducts)];
                $productName = $baseName . ' Varian ' . ceil($i / count($baseProducts)) . ' - ' . Str::random(3);
                
                $buyPrice = rand(10, 50) * 1000;
                $sellPrice = $buyPrice + (rand(5, 20) * 1000);
                $qty = rand(0, 150);
                
                $product = Product::create([
                    'category_id' => $category->id,
                    'unit_id' => $unit->id,
                    'sku' => 'DUMMY-' . str_pad($count, 4, '0', STR_PAD_LEFT),
                    'barcode' => '899' . rand(100000000, 999999999),
                    'name' => $productName,
                    'buy_price' => $buyPrice,
                    'sell_price' => $sellPrice,
                    'min_stock' => rand(5, 20),
                ]);
                
                ProductStock::create([
                    'product_id' => $product->id,
                    'store_id' => $store->id,
                    'qty' => $qty,
                ]);
                
                $count++;
            }
        }
    }
}
<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockAdjustment;
use App\Models\StockMovement;
use App\Models\StockOpnameItem;
use App\Models\Supplier;
use App\Models\TransactionItem;
use Database\Seeders\RetailGrosirDemoSeeder;
use Illuminate\Console\Command;

class SeedRetailDemoCommand extends Command
{
    protected $signature = 'pos:demo-retail {--clean : Bersihkan sisa produk/kategori F&B demo sebelum mengisi katalog Retail/Grosir}';

    protected $description = 'Mengisi data demo Retail & Grosir (kategori, satuan, 12 produk multi-satuan, supplier, dan contoh PO).';

    public function handle(): int
    {
        $cleanedProducts = 0;
        $cleanedCategories = 0;

        if ($this->option('clean')) {
            $fnbProducts = Product::where(function ($q) {
                $q->where('sku', 'like', 'FNB-%')
                    ->orWhere('photo', 'like', 'images/demo-fnb/%');
            })->get();

            foreach ($fnbProducts as $product) {
                $hasHistory = TransactionItem::where('product_id', $product->id)->exists()
                    || PurchaseItem::where('product_id', $product->id)->exists()
                    || StockOpnameItem::where('product_id', $product->id)->exists();

                $product->photo = null;
                $product->save();

                if ($hasHistory) {
                    // Aman untuk riwayat transaksi/PO lama: arsipkan lewat SoftDelete
                    $product->delete();
                } else {
                    // Bersihkan stok & ledger demo lalu hapus permanen agar kategori F&B bisa ikut dibersihkan
                    StockMovement::where('product_id', $product->id)->delete();
                    StockAdjustment::where('product_id', $product->id)->delete();
                    ProductStock::where('product_id', $product->id)->delete();
                    $product->forceDelete();
                }

                $cleanedProducts++;
            }

            // Hapus kategori sisa F&B yang benar-benar tidak punya produk (termasuk soft-deleted)
            $fnbCategorySlugs = ['kopi', 'non-kopi', 'pastry-kue', 'makanan'];
            $fnbCategories = Category::whereIn('slug', $fnbCategorySlugs)->get();

            foreach ($fnbCategories as $cat) {
                if (Product::withTrashed()->where('category_id', $cat->id)->doesntExist()) {
                    $cat->delete();
                    $cleanedCategories++;
                }
            }

            $this->info("Pembersihan F&B selesai: {$cleanedProducts} produk dibersihkan, {$cleanedCategories} kategori kosong dihapus.");
        }

        $seeder = new RetailGrosirDemoSeeder();
        $seeder->setCommand($this);
        $seeder->run();

        $this->newLine();
        $this->info('Katalog Demo Retail & Grosir siap digunakan!');
        $this->table(
            ['Entitas', 'Total Aktif'],
            [
                ['Produk Aktif', Product::count()],
                ['Kategori', Category::count()],
                ['Supplier', Supplier::count()],
                ['Purchase Order (PO)', Purchase::count()],
            ]
        );

        return self::SUCCESS;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductImportService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected ProductImportService $importService;

    public function __construct(ProductImportService $importService)
    {
        $this->importService = $importService;
    }

    public function index(Request $request)
    {
        $query = Product::with(['category', 'unit', 'altUnit', 'productStocks']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', $search)
                  ->orWhere('barcode', $search);
            });
        }

        if ($request->filled('status')) {
            $query->where('category_id', $request->status);
        }

        $pagination = $this->resolvePerPageLimit($request, fn () => (clone $query)->count());

        $products = $query->paginate($pagination['limit'])->withQueryString();
        $isPerPageCapped = $pagination['isCapped'];
        
        // Ambil kategori untuk form tambah produk
        $categories = \App\Models\Category::all();
        $units = \App\Models\Unit::all();
        
        return view('products.index', compact('products', 'categories', 'units', 'isPerPageCapped'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku',
            'buy_price' => 'nullable|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            
            // Multi-unit fields
            'is_multi_unit' => 'nullable|boolean',
            'alt_unit_id' => 'required_if:is_multi_unit,1|nullable|exists:units,id',
            'conversion_rate' => 'required_if:is_multi_unit,1|nullable|numeric|min:0.01',
            'alt_buy_price' => 'nullable|numeric|min:0',
            'alt_sell_price' => 'required_if:is_multi_unit,1|nullable|numeric|min:0',
        ]);
        
        $validated['is_multi_unit'] = $request->has('is_multi_unit');
        $validated['buy_price'] = $validated['buy_price'] ?? 0;
        $validated['min_stock'] = $validated['min_stock'] ?? 0;

        $product = Product::create($validated);
        
        // Buat data stok awal (0) di gudang default
        $storeId = $request->user()->store_id ?? (\App\Models\Store::first()->id ?? 1);
        \App\Models\ProductStock::create([
            'product_id' => $product->id,
            'store_id' => $storeId,
            'qty' => 0
        ]);

        \App\Services\ActivityLogger::log(
            'product.create',
            "Menambahkan produk baru {$product->name} (SKU: {$product->sku})",
            $product,
            null,
            ['sku' => $product->sku, 'sell_price' => $product->sell_price, 'buy_price' => $product->buy_price]
        );

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'buy_price' => 'nullable|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            
            // Multi-unit fields
            'is_multi_unit' => 'nullable|boolean',
            'alt_unit_id' => 'required_if:is_multi_unit,1|nullable|exists:units,id',
            'conversion_rate' => 'required_if:is_multi_unit,1|nullable|numeric|min:0.01',
            'alt_buy_price' => 'nullable|numeric|min:0',
            'alt_sell_price' => 'required_if:is_multi_unit,1|nullable|numeric|min:0',
        ]);
        
        $validated['is_multi_unit'] = $request->has('is_multi_unit');
        $validated['buy_price'] = $validated['buy_price'] ?? 0;
        $validated['min_stock'] = $validated['min_stock'] ?? 0;

        $oldSnapshot = $product->only(['name', 'sku', 'buy_price', 'sell_price', 'min_stock', 'is_multi_unit', 'alt_sell_price']);
        $product->update($validated);
        $newSnapshot = $product->only(['name', 'sku', 'buy_price', 'sell_price', 'min_stock', 'is_multi_unit', 'alt_sell_price']);

        \App\Services\ActivityLogger::log(
            'product.update',
            "Mengubah data produk {$product->name} (SKU: {$product->sku})",
            $product,
            $oldSnapshot,
            $newSnapshot
        );

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->productStocks()->sum('qty') > 0) {
            return back()->with('error', 'Produk tidak bisa dihapus karena masih memiliki sisa stok. Silakan kosongkan stok terlebih dahulu.');
        }

        if (\App\Models\TransactionItem::where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk tidak bisa dihapus karena terdapat di dalam riwayat transaksi.');
        }
        
        $snapshot = $product->only(['name', 'sku', 'sell_price']);
        $product->delete();
        \App\Services\ActivityLogger::log('product.delete', "Menghapus produk {$snapshot['name']} (SKU: {$snapshot['sku']})", $product, $snapshot, null);
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls',
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Fitur Impor Produk belum sepenuhnya diimplementasikan (Masih dalam tahap pengembangan / Stub).'
        ], 501);
    }
}

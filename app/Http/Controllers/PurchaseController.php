<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Services\ActivityLogger;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use InvalidArgumentException;
use RuntimeException;

class PurchaseController extends Controller
{
    public function __construct(private readonly PurchaseService $purchaseService)
    {
    }

    public function index(Request $request)
    {
        $storeId = auth()->user()->store_id ?? 1;

        $query = Purchase::with(['supplier', 'user'])
            ->withCount('items')
            ->where('store_id', $storeId);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('purchase_number', 'like', '%' . $search . '%')
                    ->orWhere('notes', 'like', '%' . $search . '%')
                    ->orWhereHas('supplier', fn ($sq) => $sq->where('name', 'like', '%' . $search . '%'));
            });
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', (int) $request->supplier_id);
        }

        if ($request->filled('status') && in_array($request->status, [Purchase::STATUS_DRAFT, Purchase::STATUS_COMPLETED, Purchase::STATUS_CANCELLED], true)) {
            $query->where('status', $request->status);
        }

        $purchases = $query->latest('id')->paginate(15)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get(['id', 'name']);

        $monthStart = now()->startOfMonth();
        $kpi = [
            'monthly_count' => Purchase::where('store_id', $storeId)
                ->where('created_at', '>=', $monthStart)
                ->count(),
            'draft_count' => Purchase::where('store_id', $storeId)
                ->where('status', Purchase::STATUS_DRAFT)
                ->count(),
            'monthly_spend' => (float) Purchase::where('store_id', $storeId)
                ->where('status', Purchase::STATUS_COMPLETED)
                ->where('received_at', '>=', $monthStart)
                ->sum('grand_total'),
        ];

        return view('purchases.index', compact('purchases', 'suppliers', 'kpi'));
    }

    public function create()
    {
        $storeId = auth()->user()->store_id ?? 1;
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        $products = Product::with(['category:id,name', 'unit:id,name,abbreviation', 'altUnit:id,name,abbreviation', 'productStocks' => fn ($q) => $q->where('store_id', $storeId)])
            ->orderBy('name')
            ->get()
            ->map(function (Product $product) {
                $currentStock = (float) ($product->productStocks->first()?->qty ?? 0);

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'category' => $product->category?->name ?? 'Umum',
                    'buy_price' => (int) $product->buy_price,
                    'sell_price' => (int) $product->sell_price,
                    'is_multi_unit' => (bool) $product->is_multi_unit,
                    'conversion_rate' => (float) ($product->conversion_rate ?: 1),
                    'alt_buy_price' => (int) ($product->alt_buy_price ?: ((float) $product->buy_price * (float) ($product->conversion_rate ?: 1))),
                    'base_unit' => $product->unit?->abbreviation ?? $product->unit?->name ?? 'Pcs',
                    'alt_unit' => $product->altUnit?->name ?? 'Dus',
                    'current_stock' => $currentStock,
                    'formatted_stock' => $product->formatQty($currentStock, true),
                ];
            })
            ->values();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'nullable|exists:suppliers,id',
            'notes' => 'nullable|string|max:500',
            'action' => 'nullable|in:draft,receive',
            'update_product_buy_price' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|gt:0|max:999999',
            'items.*.purchase_unit' => 'nullable|in:base,alt',
            'items.*.buy_price' => 'required|numeric|min:0|max:999999999',
        ], [
            'items.required' => 'Minimal satu produk harus ditambahkan ke daftar pembelian.',
            'items.min' => 'Minimal satu produk harus ditambahkan ke daftar pembelian.',
        ]);

        $receiveNow = ($validated['action'] ?? 'draft') === 'receive';
        $storeId = auth()->user()->store_id ?? 1;

        try {
            $purchase = $this->purchaseService->createPurchase([
                'supplier_id' => $validated['supplier_id'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'update_product_buy_price' => $request->boolean('update_product_buy_price', false),
                'items' => $validated['items'],
            ], (int) auth()->id(), (int) $storeId, $receiveNow);

            $message = $receiveNow
                ? "PO {$purchase->purchase_number} dibuat dan barang langsung masuk ke stok."
                : "Draft PO {$purchase->purchase_number} berhasil disimpan.";

            return redirect()->route('purchases.show', $purchase)->with('success', $message);
        } catch (InvalidArgumentException|RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Purchase $purchase)
    {
        $this->authorizeStore($purchase);

        $purchase->load(['supplier', 'user', 'store', 'items.product.unit', 'items.product.altUnit']);

        return view('purchases.show', compact('purchase'));
    }

    public function receive(Purchase $purchase)
    {
        $this->authorizeStore($purchase);

        try {
            $updated = $this->purchaseService->receivePurchase($purchase, (int) auth()->id());

            return redirect()->route('purchases.show', $updated)
                ->with('success', "Barang PO {$updated->purchase_number} telah diterima dan stok berhasil ditambahkan.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Purchase $purchase)
    {
        $this->authorizeStore($purchase);

        try {
            $updated = $this->purchaseService->cancelPurchase($purchase, (int) auth()->id());

            return redirect()->route('purchases.show', $updated)
                ->with('success', "PO {$updated->purchase_number} telah dibatalkan.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Purchase $purchase)
    {
        $this->authorizeStore($purchase);

        if ($purchase->status === Purchase::STATUS_COMPLETED) {
            return back()->with('error', 'PO yang sudah diterima tidak dapat dihapus demi menjaga akurasi riwayat stok.');
        }

        $number = $purchase->purchase_number;
        $purchase->delete();

        ActivityLogger::log(
            'purchase.delete',
            "Menghapus Purchase Order {$number}",
            null,
            ['purchase_number' => $number],
            null
        );

        return redirect()->route('purchases.index')->with('success', "PO {$number} berhasil dihapus.");
    }

    private function authorizeStore(Purchase $purchase): void
    {
        $storeId = auth()->user()->store_id ?? 1;
        if ((int) $purchase->store_id !== (int) $storeId) {
            abort(403, 'Anda tidak memiliki akses ke Purchase Order toko ini.');
        }
    }
}

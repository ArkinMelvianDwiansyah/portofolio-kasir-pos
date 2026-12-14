<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorSVG;

class ProductLabelController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['unit:id,abbreviation', 'altUnit:id,name'])
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'barcode', 'sell_price', 'is_multi_unit', 'alt_sell_price', 'unit_id', 'alt_unit_id']);

        $preselectedId = $request->integer('product_id');

        return view('products.labels', compact('products', 'preselectedId'));
    }

    public function render(Request $request)
    {
        $validated = $request->validate([
            'layout' => 'required|in:barcode_sticker,shelf_tag',
            'items' => 'required|array|min:1|max:50',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1|max:100',
        ]);

        $productIds = collect($validated['items'])->pluck('product_id')->unique();
        $products = Product::with(['unit:id,abbreviation', 'altUnit:id,name'])
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $generator = new BarcodeGeneratorSVG();
        $labels = [];
        $maxTotalLabels = 300;

        foreach ($validated['items'] as $entry) {
            $product = $products->get($entry['product_id']);
            if (!$product) {
                continue;
            }

            $code = trim((string) ($product->barcode ?: $product->sku));
            if ($code === '') {
                $code = 'PRD-' . $product->id;
            }

            $height = $validated['layout'] === 'shelf_tag' ? 28 : 34;
            $widthFactor = $validated['layout'] === 'shelf_tag' ? 1.3 : 1.5;

            try {
                $svg = $generator->getBarcode($code, $generator::TYPE_CODE_128, $widthFactor, $height);
            } catch (\Throwable $e) {
                $svg = $generator->getBarcode((string) $product->id, $generator::TYPE_CODE_128, $widthFactor, $height);
            }

            $qty = min((int) $entry['qty'], $maxTotalLabels - count($labels));
            for ($i = 0; $i < $qty; $i++) {
                $labels[] = [
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'code' => $code,
                    'price' => (float) ($product->sell_price ?? 0),
                    'unit' => $product->unit?->abbreviation ?? 'pcs',
                    'is_multi_unit' => (bool) $product->is_multi_unit,
                    'alt_unit' => $product->altUnit?->name ?? '',
                    'alt_price' => (float) ($product->alt_sell_price ?? 0),
                    'svg' => $svg,
                ];
            }

            if (count($labels) >= $maxTotalLabels) {
                break;
            }
        }

        return response()->json([
            'success' => true,
            'layout' => $validated['layout'],
            'count' => count($labels),
            'html' => view('products.partials.labels_grid', [
                'labels' => $labels,
                'layout' => $validated['layout'],
            ])->render(),
        ]);
    }
}

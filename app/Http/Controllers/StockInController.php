<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\StockIn;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockInController extends Controller
{
    public function index(): View
    {
        $stockIns = StockIn::with(['product', 'supplier'])->orderByDesc('id')->get();
        $products = Product::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('stock_in', compact('stockIns', 'products', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'product_ids' => ['nullable', 'array', 'min:1'],
            'product_ids.*' => ['required', 'integer', 'exists:products,id'],
            'cost_prices' => ['nullable', 'array', 'min:1'],
            'cost_prices.*' => ['required', 'numeric', 'min:0'],
            'selling_prices' => ['nullable', 'array', 'min:1'],
            'selling_prices.*' => ['nullable', 'numeric', 'min:0'],
            'quantities' => ['nullable', 'array', 'min:1'],
            'quantities.*' => ['required', 'integer', 'min:1'],
        ]);

        $lines = [];

        if (!empty($validated['product_ids']) && !empty($validated['quantities']) && !empty($validated['cost_prices'])) {
            foreach ($validated['product_ids'] as $index => $productId) {
                $quantity = (int) ($validated['quantities'][$index] ?? 0);
                $costPrice = (float) ($validated['cost_prices'][$index] ?? -1);
                $sellingPriceInput = $validated['selling_prices'][$index] ?? null;

                if ($quantity < 1 || $costPrice < 0) {
                    continue;
                }

                $sellingPrice = $sellingPriceInput !== null && $sellingPriceInput !== ''
                    ? (float) $sellingPriceInput
                    : (float) (
                        Stock::query()->where('product_id', (int) $productId)->value('selling_price')
                        ?? $costPrice
                    );

                $lines[] = [
                    'product_id' => (int) $productId,
                    'supplier_id' => (int) $validated['supplier_id'],
                    'cost_price' => $costPrice,
                    'selling_price' => $sellingPrice,
                    'quantity' => $quantity,
                ];
            }
        } elseif (!empty($validated['product_id']) && !empty($validated['quantity']) && isset($validated['cost_price'])) {
            $sellingPrice = $validated['selling_price']
                ?? Stock::query()
                    ->where('product_id', $validated['product_id'])
                    ->value('selling_price')
                ?? $validated['cost_price'];

            $lines[] = [
                'product_id' => (int) $validated['product_id'],
                'supplier_id' => (int) $validated['supplier_id'],
                'cost_price' => (float) $validated['cost_price'],
                'selling_price' => (float) $sellingPrice,
                'quantity' => (int) $validated['quantity'],
            ];
        }

        if ($lines === []) {
            return redirect()
                ->route('stock-in.index')
                ->withInput()
                ->withErrors(['stock_in' => 'Add at least one stock-in item.']);
        }

        foreach ($lines as $line) {
            StockIn::create($line);
        }

        return redirect()->route('stock-in.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, StockIn $stockIn): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $validated['selling_price'] = $validated['selling_price']
            ?? Stock::query()
                ->where('product_id', $validated['product_id'])
                ->value('selling_price')
            ?? $validated['cost_price'];

        $stockIn->update($validated);

        return redirect()->route('stock-in.index');
    }

    public function destroy(StockIn $stockIn): RedirectResponse
    {
        $stockIn->delete();

        return redirect()->route('stock-in.index');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockOutController extends Controller
{
    public function index(): View
    {
        $stockOuts = StockOut::with('product')->orderByDesc('id')->get();
        $products = Product::orderBy('name')->get();
        $reasons = DB::table('reasons')->orderBy('title')->get();
        $availableStocks = DB::table('stocks')
            ->select('product_id', DB::raw('COALESCE(SUM(stock_quantity), 0) as available_qty'))
            ->groupBy('product_id')
            ->pluck('available_qty', 'product_id');

        return view('stock_out', compact('stockOuts', 'products', 'reasons', 'availableStocks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'reason_id' => ['required', 'integer', 'exists:reasons,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'transaction_id' => ['nullable', 'integer', 'exists:transactions,id'],
            'product_ids' => ['nullable', 'array', 'min:1'],
            'product_ids.*' => ['required', 'integer', 'exists:products,id'],
            'quantities' => ['nullable', 'array', 'min:1'],
            'quantities.*' => ['required', 'integer', 'min:1'],
            'transaction_ids' => ['nullable', 'array', 'min:1'],
            'transaction_ids.*' => ['nullable', 'integer', 'exists:transactions,id'],
        ]);

        $lines = [];

        if (!empty($validated['product_ids']) && !empty($validated['quantities'])) {
            foreach ($validated['product_ids'] as $index => $productId) {
                $quantity = (int) ($validated['quantities'][$index] ?? 0);
                if ($quantity < 1) {
                    continue;
                }

                $lines[] = [
                    'product_id' => (int) $productId,
                    'reason_id' => (int) $validated['reason_id'],
                    'quantity' => $quantity,
                    'transaction_id' => $validated['transaction_ids'][$index] ?? $validated['transaction_id'] ?? null,
                ];
            }
        } elseif (!empty($validated['product_id']) && !empty($validated['quantity'])) {
            $lines[] = [
                'product_id' => (int) $validated['product_id'],
                'reason_id' => (int) $validated['reason_id'],
                'quantity' => (int) $validated['quantity'],
                'transaction_id' => $validated['transaction_id'] ?? null,
            ];
        }

        if ($lines === []) {
            return redirect()
                ->route('stock-out.index')
                ->withInput()
                ->withErrors(['stock_out' => 'Add at least one stock-out item.']);
        }

        $requestedByProduct = [];
        foreach ($lines as $line) {
            $productId = (int) $line['product_id'];
            $requestedByProduct[$productId] = ($requestedByProduct[$productId] ?? 0) + (int) $line['quantity'];
        }

        foreach ($requestedByProduct as $productId => $requestedQty) {
            $availableQty = (int) DB::table('stocks')
                ->where('product_id', $productId)
                ->sum('stock_quantity');

            if ($requestedQty <= $availableQty) {
                continue;
            }

            $productName = (string) DB::table('products')->where('id', $productId)->value('name');

            return redirect()
                ->route('stock-out.index')
                ->withInput()
                ->withErrors([
                    'stock' => sprintf(
                        'Insufficient stock for %s. Available: %d, Requested: %d.',
                        $productName !== '' ? $productName : "Product #{$productId}",
                        $availableQty,
                        (int) $requestedQty
                    ),
                ]);
        }

        try {
            foreach ($lines as $line) {
                StockOut::create($line);
            }
        } catch (QueryException $exception) {
            return redirect()
                ->route('stock-out.index')
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()->route('stock-out.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, StockOut $stockOut): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'reason_id' => ['required', 'integer', 'exists:reasons,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'transaction_id' => ['nullable', 'integer', 'exists:transactions,id'],
        ]);

        $stockOut->update($validated);

        return redirect()->route('stock-out.index');
    }

    public function destroy(StockOut $stockOut): RedirectResponse
    {
        $stockOut->delete();

        return redirect()->route('stock-out.index');
    }
}

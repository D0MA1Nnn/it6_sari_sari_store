<?php

namespace App\Http\Controllers;

use App\Models\Product;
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
        $products = Product::orderBy('Name')->get();
        $suppliers = Supplier::orderBy('Name')->get();

        return view('stock_in', compact('stockIns', 'products', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ProductID' => ['required', 'integer', 'exists:products,id'],
            'SupplierID' => ['required', 'integer', 'exists:suppliers,id'],
            'CostPrice' => ['required', 'numeric', 'min:0'],
            'Quantity' => ['required', 'integer', 'min:1'],
        ]);

        StockIn::create($validated);

        return redirect()->route('stock-in.index');
    }

    public function update(Request $request, StockIn $stockIn): RedirectResponse
    {
        $validated = $request->validate([
            'ProductID' => ['required', 'integer', 'exists:products,id'],
            'SupplierID' => ['required', 'integer', 'exists:suppliers,id'],
            'CostPrice' => ['required', 'numeric', 'min:0'],
            'Quantity' => ['required', 'integer', 'min:1'],
        ]);

        $stockIn->update($validated);

        return redirect()->route('stock-in.index');
    }

    public function destroy(StockIn $stockIn): RedirectResponse
    {
        $stockIn->delete();

        return redirect()->route('stock-in.index');
    }
}
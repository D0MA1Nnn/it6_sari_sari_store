<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(): View
    {
        $stocks = Stock::with('product')->orderByDesc('id')->get();
        $products = Product::orderBy('name')->get();

        return view('stocks', compact('stocks', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer'],
            'status' => ['required', 'string', 'max:255'],
        ]);

        Stock::create($validated);

        return redirect()->route('stocks.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, Stock $stock): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer'],
            'status' => ['required', 'string', 'max:255'],
        ]);

        $stock->update($validated);

        return redirect()->route('stocks.index')->with('success', 'Updated successfully');
    }

    public function destroy(Stock $stock): RedirectResponse
    {
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Deleted successfully');
    }
}

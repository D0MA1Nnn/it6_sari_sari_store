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
        $products = Product::orderBy('Name')->get();

        return view('stocks', compact('stocks', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ProductID' => ['required', 'integer', 'exists:products,id'],
            'RetailPrice' => ['required', 'numeric', 'min:0'],
            'StockQuantity' => ['required', 'integer'],
            'Status' => ['required', 'string', 'max:255'],
        ]);

        Stock::create($validated);

        return redirect()->route('stocks.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, Stock $stock): RedirectResponse
    {
        $validated = $request->validate([
            'ProductID' => ['required', 'integer', 'exists:products,id'],
            'RetailPrice' => ['required', 'numeric', 'min:0'],
            'StockQuantity' => ['required', 'integer'],
            'Status' => ['required', 'string', 'max:255'],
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

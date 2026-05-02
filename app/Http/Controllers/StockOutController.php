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
        $products = Product::orderBy('Name')->get();
        $reasons = DB::table('reasons')->orderBy('Title')->get();

        return view('stock_out', compact('stockOuts', 'products', 'reasons'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ProductID' => ['required', 'integer', 'exists:products,id'],
            'ReasonID' => ['required', 'integer', 'exists:reasons,id'],
            'Quantity' => ['required', 'integer', 'min:1'],
            'Transaction_ID' => ['nullable', 'integer', 'exists:transactions,id'],
        ]);

        try {
            StockOut::create($validated);
        } catch (QueryException $exception) {
            return redirect()
                ->route('stock-out.index')
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()->route('stock-out.index');
    }

    public function update(Request $request, StockOut $stockOut): RedirectResponse
    {
        $validated = $request->validate([
            'ProductID' => ['required', 'integer', 'exists:products,id'],
            'ReasonID' => ['required', 'integer', 'exists:reasons,id'],
            'Quantity' => ['required', 'integer', 'min:1'],
            'Transaction_ID' => ['nullable', 'integer', 'exists:transactions,id'],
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
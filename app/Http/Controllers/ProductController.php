<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $databaseUnavailable = false;

        try {
            $products = Product::with('category')->orderByDesc('id')->get();
            $categories = Category::orderBy('title')->get();
            $suppliers = Supplier::orderBy('name')->get();
            $inventory = DB::table('v_product_stock_summary')->orderByDesc('product_id')->get();
        } catch (QueryException $e) {
            $databaseUnavailable = true;

            Log::error('Products page database query failed.', [
                'message' => $e->getMessage(),
            ]);

            $products = collect();
            $categories = collect();
            $suppliers = collect();
            $inventory = collect();
        }

        return view('products', compact('products', 'categories', 'suppliers', 'inventory', 'databaseUnavailable'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        Product::create($validated);

        return redirect()->route('products.index');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $product->update($validated);

        return redirect()->route('products.index');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index');
    }
}

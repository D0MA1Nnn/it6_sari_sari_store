<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')->orderByDesc('id')->get();
        $categories = Category::orderBy('Title')->get();
        $suppliers = Supplier::orderBy('Name')->get();
        $inventory = DB::table('inventory_view')->orderByDesc('ProductID')->get();

        return view('products', compact('products', 'categories', 'suppliers', 'inventory'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'Name' => ['required', 'string', 'max:255'],
            'CategoryID' => ['required', 'integer', 'exists:categories,id'],
        ]);

        Product::create($validated);

        return redirect()->route('products.index');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'Name' => ['required', 'string', 'max:255'],
            'CategoryID' => ['required', 'integer', 'exists:categories,id'],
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
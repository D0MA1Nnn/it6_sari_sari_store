<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\PaymentTerm;
use App\Models\Product;
use App\Models\StockOut;
use App\Models\Transaction;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with(['product.stock', 'customer', 'paymentMethod', 'paymentTerm'])->orderByDesc('id')->get();
        $products = Product::with('stock')->orderBy('name')->get();
        $customers = Customer::orderBy('first_name')->get();
        $paymentMethods = PaymentMethod::orderBy('method')->get();
        $paymentTerms = PaymentTerm::orderBy('term')->get();

        return view('transactions', compact('transactions', 'products', 'customers', 'paymentMethods', 'paymentTerms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'payment_term_id' => ['required', 'integer', 'exists:payment_terms,id'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'product_ids' => ['nullable', 'array', 'min:1'],
            'product_ids.*' => ['required', 'integer', 'exists:products,id'],
            'quantities' => ['nullable', 'array', 'min:1'],
            'quantities.*' => ['required', 'integer', 'min:1'],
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
                    'quantity' => $quantity,
                ];
            }
        } elseif (!empty($validated['product_id']) && !empty($validated['quantity'])) {
            $lines[] = [
                'product_id' => (int) $validated['product_id'],
                'quantity' => (int) $validated['quantity'],
            ];
        }

        if ($lines === []) {
            return redirect()
                ->route('transactions.index')
                ->withInput()
                ->withErrors(['transaction' => 'Add at least one product item.']);
        }

        // Merge duplicate product rows from the same form submission.
        $groupedLines = [];
        foreach ($lines as $line) {
            $productId = (int) $line['product_id'];
            $groupedLines[$productId] = ($groupedLines[$productId] ?? 0) + (int) $line['quantity'];
        }

        $lines = [];
        foreach ($groupedLines as $productId => $quantity) {
            $lines[] = [
                'product_id' => $productId,
                'quantity' => $quantity,
            ];
        }

        $requestedByProduct = [];
        foreach ($lines as $line) {
            $requestedByProduct[(int) $line['product_id']] = (int) $line['quantity'];
        }

        $availableByProduct = DB::table('stocks')
            ->select('product_id', DB::raw('COALESCE(SUM(stock_quantity), 0) as available_qty'))
            ->whereIn('product_id', array_keys($requestedByProduct))
            ->groupBy('product_id')
            ->pluck('available_qty', 'product_id');

        foreach ($requestedByProduct as $productId => $requestedQty) {
            $availableQty = (int) ($availableByProduct[$productId] ?? 0);
            if ($requestedQty > $availableQty) {
                $productName = (string) DB::table('products')->where('id', $productId)->value('name');

                return redirect()
                    ->route('transactions.index')
                    ->withInput()
                    ->withErrors([
                        'stock' => sprintf(
                            'Insufficient stock for %s. Available: %d, Requested: %d.',
                            $productName !== '' ? $productName : "Product #{$productId}",
                            $availableQty,
                            $requestedQty
                        ),
                    ]);
            }
        }

        $reasonId = DB::table('reasons')
            ->whereRaw('LOWER(title) = ?', ['sales'])
            ->orWhereRaw('LOWER(title) = ?', ['sale'])
            ->orderBy('id')
            ->value('id');

        try {
            DB::transaction(function () use ($validated, $lines, &$reasonId): void {
                if (!$reasonId) {
                    $reasonId = DB::table('reasons')->insertGetId([
                        'title' => 'Sales',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                foreach ($lines as $line) {
                    $price = (float) DB::table('stocks')
                        ->where('product_id', $line['product_id'])
                        ->value('selling_price');

                    $payload = [
                        'product_id' => $line['product_id'],
                        'customer_id' => $validated['customer_id'],
                        'payment_method_id' => $validated['payment_method_id'],
                        'payment_term_id' => $validated['payment_term_id'],
                        'quantity' => $line['quantity'],
                        'selling_price' => $price,
                        'total' => $price * $line['quantity'],
                    ];

                    $transaction = Transaction::create($payload);

                    // Some databases already auto-create stock_outs via trigger after transaction insert.
                    // Update that row with Sales reason; fallback to manual insert only if trigger row is absent.
                    $updated = DB::table('stock_outs')
                        ->where('transaction_id', $transaction->id)
                        ->where('product_id', $line['product_id'])
                        ->where('quantity', $line['quantity'])
                        ->orderByDesc('id')
                        ->limit(1)
                        ->update([
                            'reason_id' => $reasonId,
                            'updated_at' => now(),
                        ]);

                    if ($updated === 0) {
                        StockOut::create([
                            'product_id' => $line['product_id'],
                            'reason_id' => $reasonId,
                            'quantity' => $line['quantity'],
                            'transaction_id' => $transaction->id,
                        ]);
                    }
                }
            });
        } catch (QueryException $exception) {
            return redirect()
                ->route('transactions.index')
                ->withInput()
                ->withErrors(['transaction' => $exception->getMessage()]);
        }

        return redirect()->route('transactions.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'payment_term_id' => ['required', 'integer', 'exists:payment_terms,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $price = (float) DB::table('stocks')
            ->where('product_id', $validated['product_id'])
            ->value('selling_price');
        $validated['selling_price'] = $price;
        $validated['total'] = $price * (int) $validated['quantity'];

        $transaction->update($validated);

        return redirect()->route('transactions.index')->with('success', 'Updated successfully');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Deleted successfully');
    }
}

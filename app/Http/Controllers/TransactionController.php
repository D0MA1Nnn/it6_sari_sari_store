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
        $products = Product::with('stock')->orderBy('Name')->get();
        $customers = Customer::orderBy('FirstName')->get();
        $paymentMethods = PaymentMethod::orderBy('Method')->get();
        $paymentTerms = PaymentTerm::orderBy('Term')->get();

        return view('transactions', compact('transactions', 'products', 'customers', 'paymentMethods', 'paymentTerms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ProductID' => ['required', 'integer', 'exists:products,id'],
            'CustomerID' => ['nullable', 'integer', 'exists:customers,id'],
            'PaymentMethodID' => ['required', 'integer', 'exists:payment_methods,id'],
            'PaymentTermID' => ['required', 'integer', 'exists:payment_terms,id'],
            'Quantity' => ['required', 'integer', 'min:1'],
        ]);

        $price = (float) DB::table('stocks')
            ->where('ProductID', $validated['ProductID'])
            ->value('RetailPrice');
        $validated['Price'] = $price;
        $validated['Total'] = $price * (int) $validated['Quantity'];

        $reasonId = DB::table('reasons')->orderBy('id')->value('id');
        if (!$reasonId) {
            return redirect()
                ->route('transactions.index')
                ->withInput()
                ->withErrors(['reason' => 'Create at least one Reason before creating a transaction.']);
        }

        try {
            DB::transaction(function () use ($validated, $reasonId): void {
                $transaction = Transaction::create($validated);

                StockOut::create([
                    'ProductID' => $validated['ProductID'],
                    'ReasonID' => $reasonId,
                    'Quantity' => $validated['Quantity'],
                    'Transaction_ID' => $transaction->id,
                ]);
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
            'ProductID' => ['required', 'integer', 'exists:products,id'],
            'CustomerID' => ['nullable', 'integer', 'exists:customers,id'],
            'PaymentMethodID' => ['required', 'integer', 'exists:payment_methods,id'],
            'PaymentTermID' => ['required', 'integer', 'exists:payment_terms,id'],
            'Quantity' => ['required', 'integer', 'min:1'],
        ]);

        $price = (float) DB::table('stocks')
            ->where('ProductID', $validated['ProductID'])
            ->value('RetailPrice');
        $validated['Price'] = $price;
        $validated['Total'] = $price * (int) $validated['Quantity'];

        $transaction->update($validated);

        return redirect()->route('transactions.index')->with('success', 'Updated successfully');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Deleted successfully');
    }
}

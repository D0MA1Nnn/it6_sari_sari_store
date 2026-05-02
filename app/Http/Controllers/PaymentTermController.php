<?php

namespace App\Http\Controllers;

use App\Models\PaymentTerm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentTermController extends Controller
{
    public function index(): View
    {
        $paymentTerms = PaymentTerm::orderByDesc('id')->get();

        return view('payment_terms', compact('paymentTerms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'Term' => ['required', 'string', 'max:255'],
        ]);

        PaymentTerm::create($validated);

        return redirect()->route('payment-terms.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, PaymentTerm $paymentTerm): RedirectResponse
    {
        $validated = $request->validate([
            'Term' => ['required', 'string', 'max:255'],
        ]);

        $paymentTerm->update($validated);

        return redirect()->route('payment-terms.index')->with('success', 'Updated successfully');
    }

    public function destroy(PaymentTerm $paymentTerm): RedirectResponse
    {
        $paymentTerm->delete();

        return redirect()->route('payment-terms.index')->with('success', 'Deleted successfully');
    }
}

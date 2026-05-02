<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = Customer::orderByDesc('id')->get();

        return view('customers', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'FirstName' => ['required', 'string', 'max:255'],
            'MiddleName' => ['required', 'string', 'max:255'],
            'LastName' => ['required', 'string', 'max:255'],
            'ContactNumber' => ['required', 'string', 'max:255'],
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'FirstName' => ['required', 'string', 'max:255'],
            'MiddleName' => ['required', 'string', 'max:255'],
            'LastName' => ['required', 'string', 'max:255'],
            'ContactNumber' => ['required', 'string', 'max:255'],
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Updated successfully');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Deleted successfully');
    }
}

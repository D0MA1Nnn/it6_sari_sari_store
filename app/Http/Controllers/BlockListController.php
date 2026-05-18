<?php

namespace App\Http\Controllers;

use App\Models\BlockList;
use App\Models\Customer;
use App\Models\Violation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlockListController extends Controller
{
    public function index(): View
    {
        $blockLists = BlockList::with(['customer', 'violation'])->orderByDesc('id')->get();
        $customers = Customer::orderBy('first_name')->get();
        $violations = Violation::orderBy('Type')->get();

        return view('block_lists', compact('blockLists', 'customers', 'violations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'violation_id' => ['required', 'integer', 'exists:violations,id'],
        ]);

        BlockList::create($validated);

        return redirect()->route('block-lists.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, BlockList $blockList): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'violation_id' => ['required', 'integer', 'exists:violations,id'],
        ]);

        $blockList->update($validated);

        return redirect()->route('block-lists.index')->with('success', 'Updated successfully');
    }

    public function destroy(BlockList $blockList): RedirectResponse
    {
        $blockList->delete();

        return redirect()->route('block-lists.index')->with('success', 'Deleted successfully');
    }
}

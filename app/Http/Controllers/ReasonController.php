<?php

namespace App\Http\Controllers;

use App\Models\Reason;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReasonController extends Controller
{
    public function index(): View
    {
        $reasons = Reason::orderByDesc('id')->get();

        return view('reasons', compact('reasons'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'Title' => ['required', 'string', 'max:255'],
        ]);

        Reason::create($validated);

        return redirect()->route('reasons.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, Reason $reason): RedirectResponse
    {
        $validated = $request->validate([
            'Title' => ['required', 'string', 'max:255'],
        ]);

        $reason->update($validated);

        return redirect()->route('reasons.index')->with('success', 'Updated successfully');
    }

    public function destroy(Reason $reason): RedirectResponse
    {
        $reason->delete();

        return redirect()->route('reasons.index')->with('success', 'Deleted successfully');
    }
}

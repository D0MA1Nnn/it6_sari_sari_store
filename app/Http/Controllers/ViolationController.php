<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ViolationController extends Controller
{
    public function index(): View
    {
        $violations = Violation::orderByDesc('id')->get();

        return view('violations', compact('violations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'Type' => ['required', 'string', 'max:255'],
        ]);

        Violation::create($validated);

        return redirect()->route('violations.index')->with('success', 'Added successfully');
    }

    public function update(Request $request, Violation $violation): RedirectResponse
    {
        $validated = $request->validate([
            'Type' => ['required', 'string', 'max:255'],
        ]);

        $violation->update($validated);

        return redirect()->route('violations.index')->with('success', 'Updated successfully');
    }

    public function destroy(Violation $violation): RedirectResponse
    {
        $violation->delete();

        return redirect()->route('violations.index')->with('success', 'Deleted successfully');
    }
}

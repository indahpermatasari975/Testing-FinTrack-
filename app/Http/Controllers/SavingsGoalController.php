<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SavingsGoalController extends Controller
{
    public function index(): View
    {
        return view('savings-goals.index', ['goals' => SavingsGoal::latest('id')->paginate(10)]);
    }

    public function create(): View
    {
        return view('savings-goals.form', ['goal' => new SavingsGoal]);
    }

    public function store(Request $request): RedirectResponse
    {
        SavingsGoal::create($this->validatedData($request));

        return redirect()->route('target.index')->with('success', 'Target tabungan berhasil ditambahkan.');
    }

    public function edit(SavingsGoal $savingsGoal): View
    {
        return view('savings-goals.form', ['goal' => $savingsGoal]);
    }

    public function update(Request $request, SavingsGoal $savingsGoal): RedirectResponse
    {
        $savingsGoal->update($this->validatedData($request));

        return redirect()->route('target.index')->with('success', 'Target tabungan berhasil diperbarui.');
    }

    public function destroy(SavingsGoal $savingsGoal): RedirectResponse
    {
        $savingsGoal->delete();

        return back()->with('success', 'Target tabungan berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'target_amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'current_amount' => ['required', 'numeric', 'min:0', 'lte:target_amount'],
            'target_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}

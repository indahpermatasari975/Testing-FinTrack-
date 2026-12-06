<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    public function index(): View
    {
        $budgets = Budget::with('category')->orderByDesc('year')->orderByDesc('month')->paginate(10);
        $usedAmounts = Transaction::query()
            ->join('accounts', 'accounts.id', '=', 'transactions.account_id')
            ->selectRaw('accounts.category_id, YEAR(transaction_date) as transaction_year, MONTH(transaction_date) as transaction_month, SUM(debit - credit) as amount')
            ->whereIn('accounts.category_id', $budgets->getCollection()->pluck('category_id'))
            ->groupBy('accounts.category_id', 'transaction_year', 'transaction_month')
            ->get()
            ->mapWithKeys(fn ($row): array => [$row->category_id.'-'.$row->transaction_month.'-'.$row->transaction_year => (float) $row->amount]);

        return view('budgets.index', compact('budgets', 'usedAmounts'));
    }

    public function create(): View
    {
        return view('budgets.form', ['budget' => new Budget(['month' => now()->month, 'year' => now()->year]), 'categories' => Category::where('type', 'expense')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Budget::create($this->validatedData($request));

        return redirect()->route('anggaran.index')->with('success', 'Anggaran berhasil ditambahkan.');
    }

    public function edit(Budget $budget): View
    {
        return view('budgets.form', ['budget' => $budget, 'categories' => Category::where('type', 'expense')->orderBy('name')->get()]);
    }

    public function update(Request $request, Budget $budget): RedirectResponse
    {
        $budget->update($this->validatedData($request, $budget));

        return redirect()->route('anggaran.index')->with('success', 'Anggaran berhasil diperbarui.');
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        $budget->delete();

        return back()->with('success', 'Anggaran berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Budget $budget = null): array
    {
        return $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('type', 'expense')),
                Rule::unique('budgets')->where(fn ($query) => $query->where('month', $request->integer('month'))->where('year', $request->integer('year')))->ignore($budget),
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with('account.category')
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(10);

        $accounts = Account::with('category')
            ->orderBy('code')
            ->get();

        return view('transactions.index', compact('transactions', 'accounts'));
    }

    public function create(): View
    {
        return view('transactions.form', ['transaction' => new Transaction(['transaction_date' => now()->toDateString()]), 'accounts' => Account::with('category')->orderBy('code')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $account = Account::with('category')->findOrFail($data['account_id']);
        $isIncome = $account->category->type === 'income';
        Transaction::create([
            'account_id' => $account->id,
            'transaction_date' => $data['date'],
            'description' => $data['description'],
            'debit' => $isIncome ? 0 : $data['amount'],
            'credit' => $isIncome ? $data['amount'] : 0,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Transaction $transaction): View
    {
        return view('transactions.form', ['transaction' => $transaction, 'accounts' => Account::with('category')->orderBy('code')->get()]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $data = $this->validatedData($request);
        $account = Account::with('category')->findOrFail($data['account_id']);
        $isIncome = $account->category->type === 'income';
        $transaction->update([
            'account_id' => $account->id,
            'transaction_date' => $data['date'],
            'description' => $data['description'],
            'debit' => $isIncome ? 0 : $data['amount'],
            'credit' => $isIncome ? $data['amount'] : 0,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
        ]);
    }
}

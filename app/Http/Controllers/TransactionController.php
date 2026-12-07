<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $query = $this->filteredTransactions($request->user(), $filters);

        $summary = (clone $query)->toBase()
            ->selectRaw('COALESCE(SUM(transactions.credit), 0) as total_income')
            ->selectRaw('COALESCE(SUM(transactions.debit), 0) as total_expense')
            ->selectRaw('COUNT(*) as transaction_count')
            ->first();

        $transactions = $query
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $accounts = $request->user()->accounts()->with('category')
            ->orderBy('code')
            ->get();

        $totalIncome = (float) $summary->total_income;
        $totalExpense = (float) $summary->total_expense;
        $transactionCount = (int) $summary->transaction_count;

        return view('transactions.index', compact(
            'transactions',
            'accounts',
            'filters',
            'totalIncome',
            'totalExpense',
            'transactionCount',
        ));
    }

    public function export(Request $request): JsonResponse
    {
        $filters = $this->validatedFilters($request);
        $query = $this->filteredTransactions($request->user(), $filters);
        $summary = (clone $query)->toBase()
            ->selectRaw('COALESCE(SUM(transactions.credit), 0) as total_income')
            ->selectRaw('COALESCE(SUM(transactions.debit), 0) as total_expense')
            ->first();

        $transactions = $query
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get()
            ->map(fn (Transaction $transaction): array => [
                'date' => $transaction->transaction_date->format('Y-m-d'),
                'account_code' => $transaction->account->code,
                'account_name' => $transaction->account->name,
                'description' => $transaction->description,
                'debit' => (float) $transaction->debit,
                'credit' => (float) $transaction->credit,
            ]);

        return response()->json([
            'transactions' => $transactions,
            'total_income' => (float) $summary->total_income,
            'total_expense' => (float) $summary->total_expense,
        ]);
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when($request->filled('start_date'), ['after_or_equal:start_date']),
            ],
            'account_id' => [
                'nullable',
                'integer',
                Rule::exists('accounts', 'id')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
            'type' => ['nullable', 'in:income,expense'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
    }

    private function filteredTransactions(User $user, array $filters): Builder
    {
        $query = Transaction::query()
            ->where('transactions.user_id', $user->id)
            ->with('account.category');

        if (! empty($filters['start_date'])) {
            $query->whereDate('transaction_date', '>=', $filters['start_date']);
        }

        if (! empty($filters['end_date'])) {
            $query->whereDate('transaction_date', '<=', $filters['end_date']);
        }

        if (! empty($filters['account_id'])) {
            $query->where('account_id', $filters['account_id']);
        }

        if (! empty($filters['type'])) {
            $query->whereHas('account.category', function ($query) use ($filters): void {
                $query->where('type', $filters['type']);
            });
        }

        if (! empty($filters['search'])) {
            $search = '%'.$filters['search'].'%';
            $query->where(function ($query) use ($search): void {
                $query->where('description', 'like', $search)
                    ->orWhereHas('account', function ($query) use ($search): void {
                        $query->where('name', 'like', $search)
                            ->orWhere('code', 'like', $search);
                    });
            });
        }

        return $query;
    }

    public function create(Request $request): View
    {
        return view('transactions.form', [
            'transaction' => new Transaction(['transaction_date' => now()->toDateString()]),
            'accounts' => $request->user()->accounts()->with('category')->orderBy('code')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $account = $request->user()->accounts()->with('category')->findOrFail($data['account_id']);
        $isIncome = $account->category->type === 'income';
        $request->user()->transactions()->create([
            'account_id' => $account->id,
            'transaction_date' => $data['date'],
            'description' => $data['description'],
            'debit' => $isIncome ? 0 : $data['amount'],
            'credit' => $isIncome ? $data['amount'] : 0,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        $transaction = $request->user()->transactions()->findOrFail($transaction->id);

        return view('transactions.form', [
            'transaction' => $transaction,
            'accounts' => $request->user()->accounts()->with('category')->orderBy('code')->get(),
        ]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $transaction = $request->user()->transactions()->findOrFail($transaction->id);
        $data = $this->validatedData($request);
        $account = $request->user()->accounts()->with('category')->findOrFail($data['account_id']);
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

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $transaction = $request->user()->transactions()->findOrFail($transaction->id);
        $transaction->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'account_id' => [
                'required',
                Rule::exists('accounts', 'id')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
            'date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
        ]);
    }
}

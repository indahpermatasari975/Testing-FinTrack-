<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $query = Account::with('category')
            ->withCount('transactions')
            ->when(! empty($filters['search']), function ($query) use ($filters): void {
                $search = '%'.$filters['search'].'%';
                $query->where(function ($query) use ($search): void {
                    $query->where('code', 'like', $search)
                        ->orWhere('name', 'like', $search);
                });
            })
            ->when(! empty($filters['category_id']), function ($query) use ($filters): void {
                $query->where('category_id', $filters['category_id']);
            });

        $accounts = $query
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('accounts.index', compact('accounts', 'categories', 'filters'));
    }

    public function create(): View
    {
        return view('accounts.form', ['account' => new Account, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Account::create($request->validate([
            'code' => ['required', 'digits:3', 'unique:accounts,code'],
            'name' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
        ]));

        return redirect()->route('akun.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(Account $account): View
    {
        return view('accounts.form', ['account' => $account, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Account $account): RedirectResponse
    {
        $account->update($request->validate([
            'code' => ['required', 'digits:3', Rule::unique('accounts', 'code')->ignore($account->id)],
            'name' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
        ]));

        return redirect()->route('akun.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Account $account): RedirectResponse
    {
        if ($account->transactions()->exists()) {
            return back()->with('error', 'Akun masih dipakai transaksi dan tidak bisa dihapus.');
        }

        $account->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }
}

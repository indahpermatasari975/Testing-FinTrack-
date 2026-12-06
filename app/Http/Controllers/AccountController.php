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
    public function index(): View
    {
        $accounts = Account::with('category')
            ->withCount('transactions')
            ->orderBy('code')
            ->paginate(10);

        $categories = Category::orderBy('name')->get();

        return view('accounts.index', compact('accounts', 'categories'));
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

<?php

namespace App\Http\Controllers;

use App\Models\Account;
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
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
        ]);

        $query = $request->user()->accounts()->with('category')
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

        $categories = $request->user()->categories()->orderBy('name')->get();

        return view('accounts.index', compact('accounts', 'categories', 'filters'));
    }

    public function create(Request $request): View
    {
        return view('accounts.form', [
            'account' => new Account,
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => [
                'required',
                'digits:3',
                Rule::unique('accounts', 'code')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
            'name' => ['required', 'string', 'max:100'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
        ]);

        $request->user()->accounts()->create($data);

        return redirect()->route('akun.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(Request $request, Account $account): View
    {
        $account = $request->user()->accounts()->findOrFail($account->id);

        return view('accounts.form', [
            'account' => $account,
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Account $account): RedirectResponse
    {
        $account = $request->user()->accounts()->findOrFail($account->id);
        $account->update($request->validate([
            'code' => [
                'required',
                'digits:3',
                Rule::unique('accounts', 'code')
                    ->where(fn ($query) => $query->where('user_id', $request->user()->id))
                    ->ignore($account->id),
            ],
            'name' => ['required', 'string', 'max:100'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', $request->user()->id)),
            ],
        ]));

        return redirect()->route('akun.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, Account $account): RedirectResponse
    {
        $account = $request->user()->accounts()->findOrFail($account->id);

        if ($account->transactions()->exists()) {
            return back()->with('error', 'Akun masih dipakai transaksi dan tidak bisa dihapus.');
        }

        $account->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Menampilkan daftar kategori
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:income,expense'],
        ]);

        $query = $request->user()->categories()->withCount('accounts');

        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%'.$filters['search'].'%');
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        $categories = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'filters'));
    }

    // Menampilkan form tambah kategori
    public function create(): View
    {
        return view('categories.form', [
            'category' => new Category,
        ]);
    }

    // Menyimpan kategori baru
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        $request->user()->categories()->create($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan form edit kategori
    public function edit(Request $request, Category $category): View
    {
        $category = $request->user()->categories()->findOrFail($category->id);

        return view('categories.form', compact('category'));
    }

    // Memperbarui kategori
    public function update(Request $request, Category $category): RedirectResponse
    {
        $category = $request->user()->categories()->findOrFail($category->id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        $category->update($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $category = $request->user()->categories()->findOrFail($category->id);

        if ($category->accounts()->exists()) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh akun.');
        }

        $category->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}

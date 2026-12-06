<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Menampilkan daftar kategori
    public function index(): View
    {
        $categories = Category::withCount('accounts')
            ->orderBy('name')
            ->get();

        $totalKategori = Category::count();

        $totalPemasukan = Category::where('type', 'income')->count();

        $totalPengeluaran = Category::where('type', 'expense')->count();

        return view('categories.index', compact(
            'categories',
            'totalKategori',
            'totalPemasukan',
            'totalPengeluaran'
        ));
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

        Category::create($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan form edit kategori
    public function edit(Category $category): View
    {
        return view('categories.form', compact('category'));
    }

    // Memperbarui kategori
    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        $category->update($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->accounts()->exists()) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh akun.');
        }

        $category->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}


@extends('layouts.app')

@section('title', 'Master Kategori')
@section('body-class', 'crud-layout')

@section('content')

{{-- Header halaman --}}
<div class="category-hero">
    <div class="category-hero-content">
        <div class="category-icon-large">
            <i class="bi bi-grid-1x2-fill"></i>
        </div>

        <div>
            <span class="category-eyebrow">PENGELOLAAN DATA</span>
            <h1>Master Kategori</h1>
            <p>
                Kelompokkan akun keuangan untuk membedakan
                pemasukan dan pengeluaran.
            </p>
        </div>
    </div>

    <a href="{{ route('kategori.create') }}" class="btn btn-category-add">
        <i class="bi bi-plus-lg me-2"></i>
        Tambah Kategori
    </a>
</div>

{{-- Ringkasan kategori --}}
<div class="row g-3 category-stat-row">

    <div class="col-md-4">
        <div class="category-stat-card stat-total">
            <div class="category-stat-icon">
                <i class="bi bi-grid-fill"></i>
            </div>

            <div class="category-stat-label">Total Kategori</div>
            <div class="category-stat-number">{{ $totalKategori }}</div>
            <div class="category-stat-description">
                Seluruh kategori terdaftar
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="category-stat-card stat-income">
            <div class="category-stat-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>

            <div class="category-stat-label">Kategori Pemasukan</div>
            <div class="category-stat-number">{{ $totalPemasukan }}</div>
            <div class="category-stat-description">
                Kategori untuk uang masuk
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="category-stat-card stat-expense">
            <div class="category-stat-icon">
                <i class="bi bi-graph-down-arrow"></i>
            </div>

            <div class="category-stat-label">Kategori Pengeluaran</div>
            <div class="category-stat-number">{{ $totalPengeluaran }}</div>
            <div class="category-stat-description">
                Kategori untuk uang keluar
            </div>
        </div>
    </div>

</div>

{{-- Daftar kategori --}}
<section class="category-table-card">

    <div class="category-table-heading">
        <div>
            <h5>Daftar Kategori</h5>
            <p>Kelola seluruh kategori keuangan FinTrack.</p>
        </div>

        <div class="category-search">
            <i class="bi bi-search"></i>

            <input
                type="text"
                id="searchCategory"
                placeholder="Cari kategori..."
                autocomplete="off"
            >
        </div>
    </div>

    <div class="table-responsive">
        <table class="table category-table">

            <thead>
                <tr>
                    <th width="7%">No.</th>
                    <th>Nama Kategori</th>
                    <th>Jenis</th>
                    <th>Jumlah Akun</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>

            <tbody id="categoryTableBody">

                @forelse($categories as $category)

                    <tr class="category-row">

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <div class="category-name-cell">

                                <div class="category-row-icon
                                    {{ $category->type === 'income' ? 'row-income' : 'row-expense' }}">

                                    <i class="bi
                                        {{ $category->type === 'income' ? 'bi-wallet2' : 'bi-receipt' }}">
                                    </i>

                                </div>

                                <span class="fw-semibold">
                                    {{ $category->name }}
                                </span>

                            </div>
                        </td>

                        <td>
                            @if($category->type === 'income')

                                <span class="category-badge income-badge">
                                    <i class="bi bi-arrow-down-left me-1"></i>
                                    Pemasukan
                                </span>

                            @else

                                <span class="category-badge expense-badge">
                                    <i class="bi bi-arrow-up-right me-1"></i>
                                    Pengeluaran
                                </span>

                            @endif
                        </td>

                        <td>
                            <span class="account-count">
                                <i class="bi bi-journal-text me-1"></i>
                                {{ $category->accounts_count }} akun
                            </span>
                        </td>

                        <td>
                            <div class="category-actions">

                                <a
                                    href="{{ route('kategori.edit', $category) }}"
                                    class="btn btn-edit-category"
                                >
                                    <i class="bi bi-pencil-square me-1"></i>
                                    Ubah
                                </a>

                                <form
                                    action="{{ route('kategori.destroy', $category) }}"
                                    method="POST"
                                    data-confirm
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-delete-category"
                                    >
                                        <i class="bi bi-trash3 me-1"></i>
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5">

                            <div class="category-empty">

                                <div class="category-empty-icon">
                                    <i class="bi bi-folder2-open"></i>
                                </div>

                                <h6>Belum Ada Kategori</h6>

                                <p>
                                    Tambahkan kategori pertama untuk mulai
                                    mengelompokkan keuangan.
                                </p>

                                <a
                                    href="{{ route('kategori.create') }}"
                                    class="btn btn-category-add btn-sm"
                                >
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Tambah Kategori
                                </a>

                            </div>

                        </td>
                    </tr>

                @endforelse

                <tr id="categoryNoResult" style="display: none;">
                    <td colspan="5">
                        <div class="category-no-result text-center py-4">
                            Kategori yang kamu cari tidak ditemukan.
                        </div>
                    </td>
                </tr>

            </tbody>

        </table>
    </div>

    <div class="category-table-footer">
        <span>
            Menampilkan {{ $categories->count() }} kategori
        </span>

        <span>
            <i class="bi bi-shield-check me-1"></i>
            Data kategori FinTrack
        </span>
    </div>

</section>

@endsection

@push('scripts')
<script>
    const searchCategory = document.getElementById('searchCategory');

    if (searchCategory) {
        searchCategory.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();

            const rows = document.querySelectorAll('.category-row');

            const noResult = document.getElementById('categoryNoResult');

            let visibleCount = 0;

            rows.forEach(function (row) {

                const text = row.textContent.toLowerCase();

                const matched = text.includes(keyword);

                row.style.display = matched ? '' : 'none';

                if (matched) {
                    visibleCount++;
                }

            });

            if (noResult) {
                noResult.style.display =
                    rows.length > 0 && visibleCount === 0 ? '' : 'none';
            }

        });
    }
</script>
@endpush

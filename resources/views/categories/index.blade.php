@extends('layouts.app')

@section('title', 'Master Kategori')
@section('body-class', 'crud-layout')

@section('content')
    <div class="crud-page-header">
        <div>
            <h1>Master Kategori</h1>
            <p>Kelola kategori pengeluaran dan pemasukan Anda</p>
        </div>

        <button type="button" class="btn btn-crud-add" id="btnTambahKategori">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </button>
    </div>

    <form method="GET" action="{{ route('kategori.index') }}" class="mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label for="categorySearch" class="form-label">Cari kategori</label>
                <input type="search" id="categorySearch" name="search" class="form-control"
                    value="{{ $filters['search'] ?? '' }}" placeholder="Masukkan nama kategori">
            </div>
            <div class="col-12 col-md-3">
                <label for="categoryTypeFilter" class="form-label">Jenis kategori</label>
                <select id="categoryTypeFilter" name="type" class="form-select">
                    <option value="">Semua jenis</option>
                    <option value="income" @selected(($filters['type'] ?? '') === 'income')>Pemasukan</option>
                    <option value="expense" @selected(($filters['type'] ?? '') === 'expense')>Pengeluaran</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <section class="crud-card">
        <div class="table-responsive">
            <table class="table crud-table-clean">
                <thead>
                    <tr>
                        <th style="width: 70px">No</th>
                        <th>Nama Kategori</th>
                        <th>Jenis</th>
                        <th>Ikon</th>
                        <th class="text-end" style="width: 170px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        @php
                            $nama = mb_strtolower($category->name);

                            if (str_contains($nama, 'makan') || str_contains($nama, 'meal')) {
                                $iconClass = 'bi-cup-hot-fill text-secondary';
                            } elseif (str_contains($nama, 'transport')) {
                                $iconClass = 'bi-car-front-fill text-danger';
                            } elseif (str_contains($nama, 'kesehatan') || str_contains($nama, 'health')) {
                                $iconClass = 'bi-heart-pulse-fill text-danger';
                            } elseif (str_contains($nama, 'belanja') || str_contains($nama, 'shop')) {
                                $iconClass = 'bi-bag-fill text-primary';
                            } elseif (str_contains($nama, 'gaji') || str_contains($nama, 'salary')) {
                                $iconClass = 'bi-cash-coin text-warning';
                            } elseif (str_contains($nama, 'bonus')) {
                                $iconClass = 'bi-gift-fill text-warning';
                            } elseif (str_contains($nama, 'family') || str_contains($nama, 'keluarga')) {
                                $iconClass = 'bi-house-heart-fill text-success';
                            } else {
                                $iconClass =
                                    $category->type === 'income'
                                        ? 'bi-wallet2 text-success'
                                        : 'bi-receipt-cutoff text-primary';
                            }
                        @endphp
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td>
                                @if ($category->type === 'income')
                                    <span class="category-badge income-badge">Pemasukan</span>
                                @else
                                    <span class="category-badge expense-badge">Pengeluaran</span>
                                @endif
                            </td>
                            <td>
                                <span class="fs-5"><i class="bi {{ $iconClass }}"></i></span>
                            </td>
                            <td class="text-end">
                                <div class="crud-action-group">
                                    <button type="button" class="btn btn-crud-edit btn-edit-category-modal"
                                        data-action="{{ route('kategori.update', $category) }}"
                                        data-name="{{ $category->name }}" data-type="{{ $category->type }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('kategori.destroy', $category) }}" method="POST" data-confirm>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-crud-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                Belum ada data kategori. Klik "Tambah Kategori" untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="crud-card-footer">
            <span>
                Menampilkan {{ $categories->firstItem() ?? 0 }} - {{ $categories->lastItem() ?? 0 }} dari
                {{ $categories->total() }} data
            </span>

            @if ($categories->hasPages())
                <div class="crud-pagination-wrap">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>

    {{-- Modal Tambah & Edit Kategori --}}
    <div class="modal fade crud-modal" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="categoryForm" method="POST" action="{{ route('kategori.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="categoryMethod" value="POST">
                    <input type="hidden" name="modal_mode" id="categoryModalMode"
                        value="{{ old('modal_mode', 'create') }}">
                    <input type="hidden" name="edit_action" id="categoryEditAction" value="{{ old('edit_action') }}">

                    <div class="modal-header">
                        <h5 class="modal-title" id="categoryModalTitle">Tambah Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="categoryName" class="form-label">Nama Kategori</label>
                            <input type="text" id="categoryName" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Masukkan nama kategori" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="categoryType" class="form-label">Jenis</label>
                            <select id="categoryType" name="type"
                                class="form-select @error('type') is-invalid @enderror" required>
                                <option value="expense" @selected(old('type', 'expense') === 'expense')>Pengeluaran</option>
                                <option value="income" @selected(old('type') === 'income')>Pemasukan</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Ikon</label>
                            <div class="d-flex align-items-center gap-2">
                                <span class="border rounded-3 px-3 py-2 bg-light fs-5">
                                    <i id="categoryIconPreview" class="bi bi-receipt-cutoff text-primary"></i>
                                </span>
                                <span class="text-secondary small">Ikon menyesuaikan nama &amp; jenis kategori secara
                                    otomatis.</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-modal-save">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const categoryModalEl = document.getElementById('categoryModal');
        const categoryModal = new bootstrap.Modal(categoryModalEl);
        const categoryForm = document.getElementById('categoryForm');
        const categoryMethod = document.getElementById('categoryMethod');
        const categoryModalMode = document.getElementById('categoryModalMode');
        const categoryEditAction = document.getElementById('categoryEditAction');
        const categoryModalTitle = document.getElementById('categoryModalTitle');
        const inputCategoryName = document.getElementById('categoryName');
        const inputCategoryType = document.getElementById('categoryType');
        const iconPreview = document.getElementById('categoryIconPreview');

        function updateCategoryIconPreview() {
            const nama = inputCategoryName.value.toLowerCase();
            const jenis = inputCategoryType.value;

            if (nama.includes('makan') || nama.includes('meal')) {
                iconPreview.className = 'bi bi-cup-hot-fill text-secondary';
            } else if (nama.includes('transport')) {
                iconPreview.className = 'bi bi-car-front-fill text-danger';
            } else if (nama.includes('belanja') || nama.includes('shop')) {
                iconPreview.className = 'bi bi-bag-fill text-primary';
            } else if (nama.includes('gaji') || nama.includes('salary')) {
                iconPreview.className = 'bi bi-cash-coin text-warning';
            } else if (nama.includes('bonus')) {
                iconPreview.className = 'bi bi-gift-fill text-warning';
            } else if (nama.includes('family') || nama.includes('keluarga')) {
                iconPreview.className = 'bi bi-house-heart-fill text-success';
            } else {
                iconPreview.className = jenis === 'income' ?
                    'bi bi-wallet2 text-success' :
                    'bi bi-receipt-cutoff text-primary';
            }
        }

        inputCategoryName.addEventListener('input', updateCategoryIconPreview);
        inputCategoryType.addEventListener('change', updateCategoryIconPreview);

        document.getElementById('btnTambahKategori').addEventListener('click', function() {
            categoryForm.action = "{{ route('kategori.store') }}";
            categoryMethod.value = 'POST';
            categoryModalMode.value = 'create';
            categoryEditAction.value = '';
            categoryModalTitle.textContent = 'Tambah Kategori';

            inputCategoryName.value = '';
            inputCategoryType.value = 'expense';
            updateCategoryIconPreview();

            categoryModal.show();
        });

        document.querySelectorAll('.btn-edit-category-modal').forEach(function(button) {
            button.addEventListener('click', function() {
                categoryForm.action = this.dataset.action;
                categoryMethod.value = 'PUT';
                categoryModalMode.value = 'edit';
                categoryEditAction.value = this.dataset.action;
                categoryModalTitle.textContent = 'Edit Kategori';

                inputCategoryName.value = this.dataset.name;
                inputCategoryType.value = this.dataset.type;
                updateCategoryIconPreview();

                categoryModal.show();
            });
        });

        @if ($errors->any() && old('modal_mode'))
            if (categoryModalMode.value === 'edit' && categoryEditAction.value) {
                categoryForm.action = categoryEditAction.value;
                categoryMethod.value = 'PUT';
                categoryModalTitle.textContent = 'Edit Kategori';
            }
            updateCategoryIconPreview();
            categoryModal.show();
        @endif
    </script>
@endpush

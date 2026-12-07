@extends('layouts.app')

@section('title', 'Master COA')
@section('body-class', 'crud-layout')

@section('content')
<div class="crud-page-header">
    <div>
        <h1>Master COA</h1>
        <p>Kelola kode, nama, dan kategori akun keuangan Anda</p>
    </div>

    <button type="button" class="btn btn-crud-add" id="btnTambahAkun">
        <i class="bi bi-plus-lg"></i> Tambah Akun
    </button>
</div>

<form method="GET" action="{{ route('akun.index') }}" class="mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-6">
            <label for="accountSearch" class="form-label">Cari COA</label>
            <input
                type="search"
                id="accountSearch"
                name="search"
                class="form-control"
                value="{{ $filters['search'] ?? '' }}"
                placeholder="Masukkan kode atau nama akun"
            >
        </div>
        <div class="col-12 col-md-3">
            <label for="accountCategoryFilter" class="form-label">Kategori</label>
            <select id="accountCategoryFilter" name="category_id" class="form-select">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                        {{ $category->name }} ({{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ route('akun.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<section class="crud-card">
    <div class="table-responsive">
        <table class="table crud-table-clean">
            <thead>
                <tr>
                    <th style="width: 70px">No</th>
                    <th>Kode</th>
                    <th>Nama Akun</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th class="text-end" style="width: 170px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $account)
                    <tr>
                        <td>{{ $accounts->firstItem() + $loop->index }}</td>
                        <td><span class="account-code">{{ $account->code }}</span></td>
                        <td class="fw-semibold">{{ $account->name }}</td>
                        <td>{{ $account->category->name }}</td>
                        <td>
                            <span class="category-badge {{ $account->category->type === 'income' ? 'income-badge' : 'expense-badge' }}">
                                {{ $account->category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="crud-action-group">
                                <button
                                    type="button"
                                    class="btn btn-crud-edit btn-edit-account"
                                    data-action="{{ route('akun.update', $account) }}"
                                    data-code="{{ $account->code }}"
                                    data-name="{{ $account->name }}"
                                    data-category-id="{{ $account->category_id }}"
                                >
                                    Edit
                                </button>

                                <form action="{{ route('akun.destroy', $account) }}" method="POST" data-confirm>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-crud-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-secondary">
                            Belum ada data akun. Klik "Tambah Akun" untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="crud-card-footer">
        <span>
            Menampilkan {{ $accounts->firstItem() ?? 0 }} - {{ $accounts->lastItem() ?? 0 }} dari {{ $accounts->total() }} data
        </span>

        @if($accounts->hasPages())
            <div class="crud-pagination-wrap">
                {{ $accounts->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>

{{-- Modal Tambah & Edit Akun --}}
<div class="modal fade crud-modal" id="accountModal" tabindex="-1" aria-labelledby="accountModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="accountForm" method="POST" action="{{ route('akun.store') }}">
                @csrf
                <input type="hidden" name="_method" id="accountMethod" value="POST">
                <input type="hidden" name="modal_mode" id="accountModalMode" value="{{ old('modal_mode', 'create') }}">
                <input type="hidden" name="edit_action" id="accountEditAction" value="{{ old('edit_action') }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="accountModalTitle">Tambah Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="accountCode" class="form-label">Kode Akun</label>
                        <input
                            type="text"
                            id="accountCode"
                            name="code"
                            maxlength="3"
                            inputmode="numeric"
                            class="form-control @error('code') is-invalid @enderror"
                            placeholder="Contoh: 401"
                            value="{{ old('code') }}"
                            required
                        >
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="accountName" class="form-label">Nama Akun</label>
                        <input
                            type="text"
                            id="accountName"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Gaji Karyawan"
                            value="{{ old('name') }}"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="accountCategoryId" class="form-label">Kategori</label>
                        <select id="accountCategoryId" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                    {{ $category->name }} ({{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-modal-save" @disabled($categories->isEmpty())>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const accountModalEl = document.getElementById('accountModal');
    const accountModal = new bootstrap.Modal(accountModalEl);
    const accountForm = document.getElementById('accountForm');
    const accountMethod = document.getElementById('accountMethod');
    const accountModalMode = document.getElementById('accountModalMode');
    const accountEditAction = document.getElementById('accountEditAction');
    const accountModalTitle = document.getElementById('accountModalTitle');

    const inputCode = document.getElementById('accountCode');
    const inputAccountName = document.getElementById('accountName');
    const inputAccountCategory = document.getElementById('accountCategoryId');

    document.getElementById('btnTambahAkun').addEventListener('click', function () {
        accountForm.action = "{{ route('akun.store') }}";
        accountMethod.value = 'POST';
        accountModalMode.value = 'create';
        accountEditAction.value = '';
        accountModalTitle.textContent = 'Tambah Akun';

        inputCode.value = '';
        inputAccountName.value = '';
        inputAccountCategory.value = '';

        accountModal.show();
    });

    document.querySelectorAll('.btn-edit-account').forEach(function (button) {
        button.addEventListener('click', function () {
            accountForm.action = this.dataset.action;
            accountMethod.value = 'PUT';
            accountModalMode.value = 'edit';
            accountEditAction.value = this.dataset.action;
            accountModalTitle.textContent = 'Edit Akun';

            inputCode.value = this.dataset.code;
            inputAccountName.value = this.dataset.name;
            inputAccountCategory.value = this.dataset.categoryId;

            accountModal.show();
        });
    });

    @if($errors->any() && old('modal_mode'))
        if (accountModalMode.value === 'edit' && accountEditAction.value) {
            accountForm.action = accountEditAction.value;
            accountMethod.value = 'PUT';
            accountModalTitle.textContent = 'Edit Akun';
        }
        accountModal.show();
    @endif
</script>
@endpush

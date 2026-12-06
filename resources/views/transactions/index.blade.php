@extends('layouts.app')

@section('title', 'Transaksi')
@section('body-class', 'crud-layout')

@section('content')
<div class="crud-page-header">
    <div>
        <h1>Transaksi</h1>
        <p>Catat dan kelola pemasukan serta pengeluaran Anda</p>
    </div>

    <button type="button" class="btn btn-crud-add" id="btnTambahTransaksi">
        <i class="bi bi-plus-lg"></i> Catat Transaksi
    </button>
</div>

<section class="crud-card">
    <div class="table-responsive">
        <table class="table crud-table-clean">
            <thead>
                <tr>
                    <th style="width: 70px">No</th>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>Nama Akun</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-end" style="width: 170px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    @php
                        $isIncome = $transaction->credit > 0;
                        $transactionAmount = $isIncome ? $transaction->credit : $transaction->debit;
                    @endphp
                    <tr>
                        <td>{{ $transactions->firstItem() + $loop->index }}</td>
                        <td class="text-nowrap">{{ $transaction->transaction_date->format('d M Y') }}</td>
                        <td><span class="account-code">{{ $transaction->account->code }}</span></td>
                        <td class="fw-semibold">{{ $transaction->account->name }}</td>
                        <td>{{ $transaction->description }}</td>
                        <td>
                            <span class="category-badge {{ $isIncome ? 'income-badge' : 'expense-badge' }}">
                                {{ $isIncome ? 'Masuk' : 'Keluar' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap fw-semibold">
                            Rp{{ number_format($transactionAmount, 0, ',', '.') }}
                        </td>
                        <td class="text-end">
                            <div class="crud-action-group">
                                <button
                                    type="button"
                                    class="btn btn-crud-edit btn-edit-transaction"
                                    data-action="{{ route('transaksi.update', $transaction) }}"
                                    data-account-id="{{ $transaction->account_id }}"
                                    data-date="{{ $transaction->transaction_date->format('Y-m-d') }}"
                                    data-description="{{ $transaction->description }}"
                                    data-amount="{{ (float) $transactionAmount }}"
                                >
                                    Edit
                                </button>

                                <form action="{{ route('transaksi.destroy', $transaction) }}" method="POST" data-confirm>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-crud-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-secondary">
                            Belum ada data transaksi. Klik "Catat Transaksi" untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="crud-card-footer">
        <span>
            Menampilkan {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} data
        </span>

        @if($transactions->hasPages())
            <div class="crud-pagination-wrap">
                {{ $transactions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>

{{-- Modal Tambah & Edit Transaksi --}}
<div class="modal fade crud-modal" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="transactionForm" method="POST" action="{{ route('transaksi.store') }}">
                @csrf
                <input type="hidden" name="_method" id="transactionMethod" value="POST">
                <input type="hidden" name="modal_mode" id="transactionModalMode" value="{{ old('modal_mode', 'create') }}">
                <input type="hidden" name="edit_action" id="transactionEditAction" value="{{ old('edit_action') }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="transactionModalTitle">Catat Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="transactionAccountId" class="form-label">Akun</label>
                        <select id="transactionAccountId" name="account_id" class="form-select @error('account_id') is-invalid @enderror" required>
                            <option value="">Pilih akun</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}" @selected((string) old('account_id') === (string) $account->id)>
                                    {{ $account->code }} · {{ $account->name }} ({{ $account->category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                                </option>
                            @endforeach
                        </select>
                        @error('account_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="transactionDate" class="form-label">Tanggal</label>
                        <input
                            type="date"
                            id="transactionDate"
                            name="date"
                            class="form-control @error('date') is-invalid @enderror"
                            value="{{ old('date', now('Asia/Jakarta')->toDateString()) }}"
                            required
                        >
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="transactionDescription" class="form-label">Keterangan</label>
                        <input
                            type="text"
                            id="transactionDescription"
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Contoh: Makan siang"
                            value="{{ old('description') }}"
                            required
                        >
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="transactionAmount" class="form-label">Jumlah (Rp)</label>
                        <input
                            type="number"
                            id="transactionAmount"
                            name="amount"
                            min="1"
                            step="any"
                            class="form-control @error('amount') is-invalid @enderror"
                            placeholder="Contoh: 50000"
                            value="{{ old('amount') }}"
                            required
                        >
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-modal-save" @disabled($accounts->isEmpty())>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const transactionModalEl = document.getElementById('transactionModal');
    const transactionModal = new bootstrap.Modal(transactionModalEl);
    const transactionForm = document.getElementById('transactionForm');
    const transactionMethod = document.getElementById('transactionMethod');
    const transactionModalMode = document.getElementById('transactionModalMode');
    const transactionEditAction = document.getElementById('transactionEditAction');
    const transactionModalTitle = document.getElementById('transactionModalTitle');

    const inputTxAccount = document.getElementById('transactionAccountId');
    const inputTxDate = document.getElementById('transactionDate');
    const inputTxDesc = document.getElementById('transactionDescription');
    const inputTxAmount = document.getElementById('transactionAmount');

    document.getElementById('btnTambahTransaksi').addEventListener('click', function () {
        transactionForm.action = "{{ route('transaksi.store') }}";
        transactionMethod.value = 'POST';
        transactionModalMode.value = 'create';
        transactionEditAction.value = '';
        transactionModalTitle.textContent = 'Catat Transaksi';

        inputTxAccount.value = '';
        inputTxDate.value = "{{ now('Asia/Jakarta')->toDateString() }}";
        inputTxDesc.value = '';
        inputTxAmount.value = '';

        transactionModal.show();
    });

    document.querySelectorAll('.btn-edit-transaction').forEach(function (button) {
        button.addEventListener('click', function () {
            transactionForm.action = this.dataset.action;
            transactionMethod.value = 'PUT';
            transactionModalMode.value = 'edit';
            transactionEditAction.value = this.dataset.action;
            transactionModalTitle.textContent = 'Edit Transaksi';

            inputTxAccount.value = this.dataset.accountId;
            inputTxDate.value = this.dataset.date;
            inputTxDesc.value = this.dataset.description;
            inputTxAmount.value = this.dataset.amount;

            transactionModal.show();
        });
    });

    @if($errors->any() && old('modal_mode'))
        if ("{{ old('modal_mode') }}" === 'edit' && "{{ old('edit_action') }}") {
            transactionForm.action = "{{ old('edit_action') }}";
            transactionMethod.value = 'PUT';
            transactionModalTitle.textContent = 'Edit Transaksi';
        }
        transactionModal.show();
    @endif
</script>
@endpush

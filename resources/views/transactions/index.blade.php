@extends('layouts.app')

@section('title', 'Transaksi')
@section('body-class', 'crud-layout')

@push('styles')
<style>
    .transaction-filter-grid {
        display: grid;
        grid-template-columns: minmax(140px, .9fr) minmax(140px, .9fr) minmax(180px, 1.15fr) minmax(140px, .9fr) minmax(180px, 1.1fr) auto;
        align-items: end;
        gap: 16px 12px;
    }

    .transaction-filter-field {
        min-width: 0;
    }

    .transaction-filter-field .form-label {
        display: block;
        margin-bottom: 10px;
        color: #30475e;
        font-size: 16px;
        font-weight: 700;
    }

    .transaction-filter-field .form-control,
    .transaction-filter-field .form-select {
        min-height: 64px;
    }

    .transaction-filter-actions {
        display: flex;
        gap: 8px;
    }

    .transaction-filter-actions .btn {
        min-height: 44px;
        padding-inline: 18px;
        white-space: nowrap;
    }

    @media (max-width: 1300px) {
        .transaction-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .transaction-filter-search,
        .transaction-filter-actions {
            grid-column: 1 / -1;
        }

        .transaction-filter-actions {
            justify-content: flex-end;
        }
    }

    @media (max-width: 575px) {
        .transaction-filter-grid {
            grid-template-columns: 1fr;
        }

        .transaction-filter-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .transaction-filter-actions .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="crud-page-header">
    <div>
        <h1>Transaksi</h1>
        <p>Catat dan kelola pemasukan serta pengeluaran Anda</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" id="downloadTransactionsExcel" class="btn btn-outline-success" data-export-url="{{ route('transaksi.export', $filters) }}">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </button>
        <button type="button" class="btn btn-crud-add" id="btnTambahTransaksi">
            <i class="bi bi-plus-lg"></i> Catat Transaksi
        </button>
    </div>
</div>

<section class="transaction-filter-section mb-4" aria-label="Filter transaksi">
    <form method="GET" action="{{ route('transaksi.index') }}">
        <div class="transaction-filter-grid">
            <div class="transaction-filter-field">
                <label for="transactionStartDate" class="form-label">Tanggal mulai</label>
                <input type="date" id="transactionStartDate" name="start_date" class="form-control" value="{{ $filters['start_date'] ?? '' }}">
            </div>
            <div class="transaction-filter-field">
                <label for="transactionEndDate" class="form-label">Tanggal akhir</label>
                <input type="date" id="transactionEndDate" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ $filters['end_date'] ?? '' }}">
                @error('end_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="transaction-filter-field transaction-filter-account">
                <label for="transactionAccountFilter" class="form-label">Akun COA</label>
                <select id="transactionAccountFilter" name="account_id" class="form-select">
                    <option value="">Semua akun</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" @selected((string) ($filters['account_id'] ?? '') === (string) $account->id)>
                            {{ $account->code }} · {{ $account->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="transaction-filter-field">
                <label for="transactionTypeFilter" class="form-label">Jenis transaksi</label>
                <select id="transactionTypeFilter" name="type" class="form-select">
                    <option value="">Semua jenis</option>
                    <option value="income" @selected(($filters['type'] ?? '') === 'income')>Pemasukan</option>
                    <option value="expense" @selected(($filters['type'] ?? '') === 'expense')>Pengeluaran</option>
                </select>
            </div>
            <div class="transaction-filter-field transaction-filter-search">
                <label for="transactionSearch" class="form-label">Pencarian</label>
                <input
                    type="search"
                    id="transactionSearch"
                    name="search"
                    class="form-control"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Akun, kode, atau keterangan"
                >
            </div>
            <div class="transaction-filter-actions">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>
</section>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <div class="crud-card p-3 h-100">
            <div class="text-secondary small">Total pemasukan</div>
            <div class="fs-5 fw-semibold">Rp{{ number_format($totalIncome, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="crud-card p-3 h-100">
            <div class="text-secondary small">Total pengeluaran</div>
            <div class="fs-5 fw-semibold">Rp{{ number_format($totalExpense, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="crud-card p-3 h-100">
            <div class="text-secondary small">Jumlah transaksi</div>
            <div class="fs-5 fw-semibold">{{ number_format($transactionCount, 0, ',', '.') }}</div>
        </div>
    </div>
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
                    <th class="text-end">Debit</th>
                    <th class="text-end">Credit</th>
                    <th class="text-end" style="width: 170px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transactions->firstItem() + $loop->index }}</td>
                        <td class="text-nowrap">{{ $transaction->transaction_date->format('d M Y') }}</td>
                        <td><span class="account-code">{{ $transaction->account->code }}</span></td>
                        <td class="fw-semibold">{{ $transaction->account->name }}</td>
                        <td>{{ $transaction->description }}</td>
                        <td class="text-end text-nowrap">Rp{{ number_format((float) $transaction->debit, 0, ',', '.') }}</td>
                        <td class="text-end text-nowrap">Rp{{ number_format((float) $transaction->credit, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <div class="crud-action-group">
                                <button
                                    type="button"
                                    class="btn btn-crud-edit btn-edit-transaction"
                                    data-action="{{ route('transaksi.update', $transaction) }}"
                                    data-account-id="{{ $transaction->account_id }}"
                                    data-date="{{ $transaction->transaction_date->format('Y-m-d') }}"
                                    data-description="{{ $transaction->description }}"
                                    data-amount="{{ (float) ($transaction->credit > 0 ? $transaction->credit : $transaction->debit) }}"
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
<script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.min.js"></script>
<script>
    const exportTransactionsButton = document.getElementById('downloadTransactionsExcel');

    exportTransactionsButton.addEventListener('click', async function () {
        if (!window.XLSX) {
            alert('Pustaka Excel belum termuat. Periksa koneksi internet, lalu coba lagi.');
            return;
        }

        exportTransactionsButton.disabled = true;

        try {
            const response = await fetch(exportTransactionsButton.dataset.exportUrl, {
                headers: { Accept: 'application/json' }
            });

            if (!response.ok) {
                throw new Error('Data transaksi gagal dimuat.');
            }

            const result = await response.json();
            const rows = [
                ['Tanggal', 'Kode COA', 'Nama Akun', 'Keterangan', 'Debit', 'Credit'],
                ...result.transactions.map(function (transaction) {
                    return [
                        transaction.date,
                        transaction.account_code,
                        transaction.account_name,
                        transaction.description,
                        Number(transaction.debit),
                        Number(transaction.credit)
                    ];
                })
            ];
            rows.push([
                'Total Pemasukan & Pengeluaran',
                '',
                '',
                '',
                Number(result.total_expense),
                Number(result.total_income)
            ]);

            const worksheet = XLSX.utils.aoa_to_sheet(rows);
            const totalRowNumber = rows.length - 1;
            const headerStyle = {
                font: { bold: true, color: { rgb: 'FFFFFF' } },
                fill: { patternType: 'solid', fgColor: { rgb: '08765E' } },
                alignment: { horizontal: 'center', vertical: 'center' }
            };
            const totalLabelStyle = {
                font: { bold: true, color: { rgb: '243B16' } },
                fill: { patternType: 'solid', fgColor: { rgb: '92D050' } },
                alignment: { horizontal: 'center', vertical: 'center' }
            };
            const totalAmountStyle = {
                font: { bold: true, color: { rgb: '243B16' } },
                fill: { patternType: 'solid', fgColor: { rgb: '92D050' } },
                alignment: { horizontal: 'right', vertical: 'center' },
                numFmt: '"Rp" #,##0.00'
            };

            rows[0].forEach(function (unused, columnNumber) {
                const address = XLSX.utils.encode_cell({ r: 0, c: columnNumber });
                worksheet[address].s = headerStyle;
            });

            for (let rowNumber = 1; rowNumber < rows.length; rowNumber++) {
                [4, 5].forEach(function (columnNumber) {
                    const address = XLSX.utils.encode_cell({ r: rowNumber, c: columnNumber });
                    const cell = worksheet[address];
                    if (cell) {
                        cell.z = '"Rp" #,##0.00';
                    }
                });
            }

            for (let columnNumber = 0; columnNumber < 6; columnNumber++) {
                const address = XLSX.utils.encode_cell({ r: totalRowNumber, c: columnNumber });
                if (!worksheet[address]) {
                    worksheet[address] = { t: 's', v: '' };
                }
                worksheet[address].s = columnNumber >= 4 ? totalAmountStyle : totalLabelStyle;
            }
            worksheet['!merges'] = [{
                s: { r: totalRowNumber, c: 0 },
                e: { r: totalRowNumber, c: 3 }
            }];

            worksheet['!cols'] = [
                { wch: 14 },
                { wch: 14 },
                { wch: 24 },
                { wch: 40 },
                { wch: 18 },
                { wch: 18 }
            ];

            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Transaksi');
            XLSX.writeFile(workbook, 'transaksi-{{ now("Asia/Jakarta")->format("Y-m-d") }}.xlsx');
        } catch (error) {
            console.error(error);
            alert('Export Excel gagal. Silakan coba kembali.');
        } finally {
            exportTransactionsButton.disabled = false;
        }
    });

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
        if (transactionModalMode.value === 'edit' && transactionEditAction.value) {
            transactionForm.action = transactionEditAction.value;
            transactionMethod.value = 'PUT';
            transactionModalTitle.textContent = 'Edit Transaksi';
        }
        transactionModal.show();
    @endif
</script>
@endpush

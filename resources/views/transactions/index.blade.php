@extends('layouts.app')

@section('title', 'Transaksi')
@section('body-class', 'crud-layout')

@section('content')
<div class="resource-hero">
    <div class="resource-hero-content">
        <div class="resource-icon resource-icon-green"><i class="bi bi-arrow-left-right"></i></div>
        <div>
            <span class="resource-eyebrow">CATATAN KEUANGAN</span>
            <h1>Transaksi</h1>
            <p>Catat dan kelola uang yang masuk maupun keluar.</p>
        </div>
    </div>

    <a href="{{ route('transaksi.create') }}" class="btn resource-add-button">
        <i class="bi bi-plus-lg me-2"></i>Catat transaksi
    </a>
</div>

<section class="resource-table-card">
    <div class="resource-table-heading">
        <div>
            <h2>Daftar transaksi</h2>
            <p>Seluruh transaksi yang tersimpan di FinTrack.</p>
        </div>
        <span class="resource-total"><i class="bi bi-receipt me-1"></i>{{ $transactions->total() }} transaksi</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover resource-table transaction-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>Nama akun</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    @php
                        $isIncome = $transaction->credit > 0;
                        $transactionAmount = $isIncome ? $transaction->credit : $transaction->debit;
                    @endphp
                    <tr>
                        <td class="text-secondary">{{ $transactions->firstItem() + $loop->index }}</td>
                        <td class="text-nowrap">{{ $transaction->transaction_date->format('d M Y') }}</td>
                        <td><span class="account-code">{{ $transaction->account->code }}</span></td>
                        <td class="fw-semibold">{{ $transaction->account->name }}</td>
                        <td class="transaction-description">{{ $transaction->description }}</td>
                        <td>
                            <span class="category-badge {{ $isIncome ? 'income-badge' : 'expense-badge' }}">
                                {{ $isIncome ? 'Masuk' : 'Keluar' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap fw-semibold">Rp{{ number_format($transactionAmount, 0, ',', '.') }}</td>
                        <td>
                            <div class="resource-actions">
                                <a href="{{ route('transaksi.edit', $transaction) }}" class="btn btn-edit-category">
                                    <i class="bi bi-pencil-square me-1"></i>Ubah
                                </a>
                                <form action="{{ route('transaksi.destroy', $transaction) }}" method="POST" data-confirm>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete-category">
                                        <i class="bi bi-trash3 me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="resource-empty">
                                <span><i class="bi bi-receipt"></i></span>
                                <h3>Belum ada transaksi</h3>
                                <p>Tambahkan transaksi pertama untuk melihat catatan keuangan.</p>
                                <a href="{{ route('transaksi.create') }}" class="btn resource-add-button btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i>Catat transaksi
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
        <div class="resource-pagination">
            {{ $transactions->links('pagination::bootstrap-5') }}
        </div>
    @endif

    <div class="resource-table-footer">
        <span>Jumlah transaksi: {{ $transactions->total() }}</span>
        <span>Urutan terbaru lebih dahulu</span>
    </div>
</section>
@endsection

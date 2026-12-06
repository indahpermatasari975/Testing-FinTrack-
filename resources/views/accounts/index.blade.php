@extends('layouts.app')

@section('title', 'Master COA')
@section('body-class', 'crud-layout')

@section('content')
<div class="resource-hero">
    <div class="resource-hero-content">
        <div class="resource-icon resource-icon-blue"><i class="bi bi-journal-text"></i></div>
        <div>
            <span class="resource-eyebrow">PENGELOLAAN DATA</span>
            <h1>Master COA</h1>
            <p>Atur kode, nama, dan kategori akun keuangan.</p>
        </div>
    </div>

    <a href="{{ route('akun.create') }}" class="btn resource-add-button">
        <i class="bi bi-plus-lg me-2"></i>Tambah akun
    </a>
</div>

<section class="resource-table-card">
    <div class="resource-table-heading">
        <div>
            <h2>Daftar akun keuangan</h2>
            <p>Jumlah akun yang tersimpan: {{ $accounts->count() }}</p>
        </div>
        <span class="resource-total"><i class="bi bi-journal-check me-1"></i>{{ $accounts->count() }} akun</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover resource-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode</th>
                    <th>Nama akun</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $account)
                    <tr>
                        <td class="text-secondary">{{ $loop->iteration }}</td>
                        <td><span class="account-code">{{ $account->code }}</span></td>
                        <td class="fw-semibold">{{ $account->name }}</td>
                        <td>{{ $account->category->name }}</td>
                        <td>
                            <span class="category-badge {{ $account->category->type === 'income' ? 'income-badge' : 'expense-badge' }}">
                                {{ $account->category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </td>
                        <td>
                            <div class="resource-actions">
                                <a href="{{ route('akun.edit', $account) }}" class="btn btn-edit-category">
                                    <i class="bi bi-pencil-square me-1"></i>Ubah
                                </a>
                                <form action="{{ route('akun.destroy', $account) }}" method="POST" data-confirm>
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
                        <td colspan="6">
                            <div class="resource-empty">
                                <span><i class="bi bi-journal-x"></i></span>
                                <h3>Belum ada akun</h3>
                                <p>Tambahkan akun pertama untuk mulai mencatat keuangan.</p>
                                <a href="{{ route('akun.create') }}" class="btn resource-add-button btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah akun
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="resource-table-footer">
        <span>Data akun FinTrack</span>
        <span>Kode akun tersusun dari yang terkecil</span>
    </div>
</section>
@endsection

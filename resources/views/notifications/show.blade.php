@extends('layouts.app')

@section('title', 'Detail Notifikasi')
@section('body-class', 'crud-layout')

@section('content')
<div class="notification-page">
    <div class="page-head crud-head">
        <div><span class="notification-eyebrow">DETAIL AKTIVITAS</span><h1>{{ $notification->title }}</h1><p>{{ $notification->created_at->locale('id')->translatedFormat('l, d F Y, H:i') }} WIB</p></div>
        <a href="{{ route('notifikasi.index') }}" class="btn btn-outline-secondary">← Kembali</a>
    </div>

    <article class="notification-detail-card">
        <div class="notification-insight mb-4"><i class="bi bi-info-circle-fill"></i><span>{{ $notification->message }}</span></div>
        @if($notification->type === 'daily_expense')
            <div class="notification-section-heading mb-3"><div><span class="notification-eyebrow">RINGKASAN HARIAN</span><h2>{{ $notification->summary_date?->locale('id')->translatedFormat('l, d F Y') }}</h2></div><span class="notification-date-icon"><i class="bi bi-calendar2-check"></i></span></div>
            <div class="notification-summary-total"><span>Total pengeluaran</span><strong>Rp{{ number_format((float) $notification->total_expense, 0, ',', '.') }}</strong><small>{{ $notification->transaction_count }} transaksi</small></div>
            @if(count($notification->category_details ?? []) > 0)
                <h3 class="notification-category-heading">Rincian kategori</h3>
                @foreach($notification->category_details as $category)
                    <div class="notification-detail-category"><strong><i class="bi bi-receipt-cutoff me-2 text-success"></i>{{ $category['name'] }}</strong><span>Rp{{ number_format((float) $category['amount'], 0, ',', '.') }} <small class="text-secondary fw-normal">· {{ $category['transaction_count'] }} transaksi</small></span></div>
                @endforeach
            @else
                <div class="notification-empty-day"><span><i class="bi bi-sun"></i></span><div><strong>Hari ini belum ada pengeluaran</strong><p>Catatan ini tersimpan sebagai ringkasan harian.</p></div></div>
            @endif
        @endif

        <div class="d-flex justify-content-end mt-4">
            <form method="POST" action="{{ route('notifikasi.destroy', $notification) }}" data-confirm>@csrf @method('DELETE')<button class="btn notification-delete-button px-3" type="submit"><i class="bi bi-trash3 me-2"></i>Hapus notifikasi</button></form>
        </div>
    </article>
</div>
@endsection

@push('styles')
<style>
    .notification-category-heading{margin:21px 0 8px;color:#263f55;font-size:14px;font-weight:750}
</style>
@endpush

@extends('layouts.app')

@section('title', 'Notifikasi')
@section('body-class', 'crud-layout')

@section('content')
<div class="notification-page">
    <header class="notification-hero">
        <div>
            <span class="notification-eyebrow">PUSAT AKTIVITAS</span>
            <h1>Notifikasi</h1>
            <p>Pantau pengeluaran dan aktivitas keuangan harianmu.</p>
        </div>
    </header>

    <section class="row g-3 notification-stats" aria-label="Ringkasan hari ini">
        <div class="col-12 col-md-4">
            <article class="notification-stat-card">
                <div class="notification-stat-icon expense"><i class="bi bi-cash-stack"></i></div>
                <div><span>Total Pengeluaran Hari Ini</span><strong>Rp{{ number_format($totalExpense, 0, ',', '.') }}</strong><small>{{ \Illuminate\Support\Carbon::parse($today)->locale('id')->translatedFormat('l, d F Y') }}</small></div>
            </article>
        </div>
        <div class="col-12 col-md-4">
            <article class="notification-stat-card">
                <div class="notification-stat-icon transactions"><i class="bi bi-receipt"></i></div>
                <div><span>Jumlah Transaksi</span><strong>{{ $transactionCount }}</strong><small>Transaksi pengeluaran hari ini</small></div>
            </article>
        </div>
        <div class="col-12 col-md-4">
            <article class="notification-stat-card">
                <div class="notification-stat-icon schedule"><i class="bi bi-clock-history"></i></div>
                <div><span>Jadwal Ringkasan</span><strong>20.00 WIB</strong><small>Setiap hari</small></div>
            </article>
        </div>
    </section>

    <section class="notification-summary-card">
        <div class="notification-section-heading">
            <div>
                <span class="notification-eyebrow">RINGKASAN PENGELUARAN HARIAN</span>
                <h2>Aktivitas hari ini</h2>
                <p>{{ \Illuminate\Support\Carbon::parse($today)->locale('id')->translatedFormat('l, d F Y') }}</p>
            </div>
            <span class="notification-date-icon"><i class="bi bi-calendar2-check"></i></span>
        </div>

        <div class="notification-summary-total">
            <span>Total uang keluar</span>
            <strong>Rp{{ number_format($totalExpense, 0, ',', '.') }}</strong>
            <small>{{ $transactionCount }} transaksi pengeluaran</small>
        </div>

        @if($todayCategories->isNotEmpty())
            <div class="notification-category-list">
                <h3>Rincian berdasarkan kategori</h3>
                @foreach($todayCategories as $category)
                    @php($percentage = $totalExpense > 0 ? min(100, ($category['amount'] / $totalExpense) * 100) : 0)
                    <div class="notification-category-row">
                        <span class="notification-category-icon"><i class="bi {{ $category['icon'] }}"></i></span>
                        <div class="notification-category-content">
                            <div class="notification-category-label"><strong>{{ $category['name'] }}</strong><span>Rp{{ number_format($category['amount'], 0, ',', '.') }}</span></div>
                            <div class="progress notification-progress" role="progressbar" aria-label="{{ $category['name'] }}" aria-valuenow="{{ round($percentage) }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $percentage }}%"></div></div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($largestCategory)
                <div class="notification-insight"><i class="bi bi-lightbulb-fill"></i><span>Pengeluaran terbesar hari ini ada di kategori <strong>{{ $largestCategory['name'] }}</strong>. Terus atur prioritas agar keuangan tetap sehat.</span></div>
            @endif
        @else
            <div class="notification-empty-day"><span><i class="bi bi-sun"></i></span><div><strong>Belum ada pengeluaran hari ini</strong><p>Hari yang baik untuk menjaga rencana keuanganmu.</p></div></div>
        @endif
    </section>

    <section class="notification-history-card">
        <div class="notification-section-heading notification-history-heading">
            <div><span class="notification-eyebrow">AKTIVITAS TERSIMPAN</span><h2>Riwayat notifikasi</h2><p>Ringkasan harian dan pembaruan akunmu.</p></div>
            <span class="notification-unread-count"><i class="bi bi-bell me-1"></i>{{ $unreadNotificationsCount ?? 0 }} belum dibaca</span>
        </div>

        <nav class="notification-filters" aria-label="Filter notifikasi">
            <a href="{{ route('notifikasi.index', ['filter' => 'all']) }}" class="{{ $filter === 'all' ? 'active' : '' }}">Semua</a>
            <a href="{{ route('notifikasi.index', ['filter' => 'unread']) }}" class="{{ $filter === 'unread' ? 'active' : '' }}">Belum Dibaca</a>
            <a href="{{ route('notifikasi.index', ['filter' => 'read']) }}" class="{{ $filter === 'read' ? 'active' : '' }}">Sudah Dibaca</a>
        </nav>

        <div class="notification-list">
            @forelse($notifications as $notification)
                <article class="notification-item {{ $notification->is_read ? '' : 'unread' }}">
                    <span class="notification-item-icon"><i class="bi {{ $notification->type === 'daily_expense' ? 'bi-bar-chart-line-fill' : 'bi-bell-fill' }}"></i></span>
                    <div class="notification-item-content">
                        <div class="notification-item-title"><a href="{{ route('notifikasi.show', $notification) }}">{{ $notification->title }}</a>@unless($notification->is_read)<span class="notification-new-dot" aria-label="Belum dibaca"></span>@endunless</div>
                        <p>{{ $notification->message }}</p>
                        <small><i class="bi bi-clock me-1"></i>{{ $notification->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB</small>
                    </div>
                    @if($notification->type === 'daily_expense')
                        <strong class="notification-item-amount">Rp{{ number_format((float) $notification->total_expense, 0, ',', '.') }}</strong>
                    @endif
                    <div class="notification-item-actions">
                        <a class="btn notification-view-button" href="{{ route('notifikasi.show', $notification) }}" aria-label="Lihat notifikasi"><i class="bi bi-arrow-up-right"></i></a>
                        @unless($notification->is_read)
                            <form method="POST" action="{{ route('notifikasi.read', $notification) }}">@csrf<button class="btn notification-view-button" type="submit" aria-label="Tandai sudah dibaca"><i class="bi bi-check2"></i></button></form>
                        @endunless
                        <form method="POST" action="{{ route('notifikasi.destroy', $notification) }}" data-confirm>@csrf @method('DELETE')<button class="btn notification-delete-button" type="submit" aria-label="Hapus notifikasi"><i class="bi bi-trash3"></i></button></form>
                    </div>
                </article>
            @empty
                <div class="notification-history-empty"><i class="bi bi-inbox"></i><strong>Belum ada notifikasi</strong><p>Ringkasan pengeluaran harian akan muncul di sini setelah pukul 20.00 WIB.</p></div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="notification-pagination">{{ $notifications->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
</div>
@endsection

@push('styles')
<style>
    .notification-sidebar-badge{margin-left:auto;min-width:21px;padding:2px 6px;border-radius:999px;background:#d8fbef;color:#087a5b;text-align:center;font-size:10px;font-weight:800}
    .notification-page{max-width:1180px;margin:0 auto}.notification-hero,.notification-section-heading{display:flex;align-items:center;justify-content:space-between;gap:18px}
    .notification-hero{margin-bottom:25px}.notification-eyebrow{display:block;color:#07966c;font-size:10px;font-weight:800;letter-spacing:1.35px}.notification-hero h1{margin:5px 0 4px;color:#102d46;font-size:30px;font-weight:800}.notification-hero p,.notification-section-heading p{margin:0;color:#7b8da1;font-size:14px}
    .notification-mark-all{border:1px solid #bfeadb;border-radius:12px;background:#e9fbf3;color:#07825e;padding:11px 16px;font-weight:700}.notification-mark-all:hover{background:#d7f6e9;color:#066e50}
    .notification-stat-card{display:flex;align-items:center;gap:15px;height:100%;min-height:112px;padding:20px;border:1px solid #e5edf2;border-radius:17px;background:white;box-shadow:0 8px 24px #15334b08}.notification-stat-icon{display:grid;flex:0 0 47px;height:47px;place-items:center;border-radius:14px;font-size:20px}.notification-stat-icon.expense{background:#e6f8f0;color:#07835e}.notification-stat-icon.transactions{background:#eef2ff;color:#5269c9}.notification-stat-icon.schedule{background:#fff5e8;color:#bd7a1b}.notification-stat-card span,.notification-stat-card small{display:block;color:#7b8da1;font-size:12px}.notification-stat-card strong{display:block;margin:2px 0;color:#17334d;font-size:21px;font-weight:800}.notification-summary-card,.notification-history-card{margin-top:22px;padding:25px;border:1px solid #e5edf2;border-radius:20px;background:#fff;box-shadow:0 10px 28px #15334b08}.notification-section-heading h2{margin:4px 0 3px;color:#17334d;font-size:20px;font-weight:800}.notification-date-icon{display:grid;width:43px;height:43px;place-items:center;border-radius:13px;background:#e9f9f2;color:#07835e;font-size:19px}
    .notification-summary-total{display:flex;flex-direction:column;margin:22px 0 23px;padding:19px 21px;border-radius:15px;background:linear-gradient(110deg,#f0fbf6,#f7fcfa)}.notification-summary-total span,.notification-summary-total small{color:#71869a;font-size:12px}.notification-summary-total strong{color:#087d5b;font-size:27px;font-weight:800}.notification-category-list h3{margin:0 0 15px;color:#263f55;font-size:14px;font-weight:750}.notification-category-row{display:flex;align-items:center;gap:12px;margin:13px 0}.notification-category-icon{display:grid;flex:0 0 37px;height:37px;place-items:center;border-radius:12px;background:#f1f7f5;color:#098262;font-size:16px}.notification-category-content{flex:1;min-width:0}.notification-category-label{display:flex;justify-content:space-between;gap:12px;margin-bottom:7px;color:#264056;font-size:13px}.notification-category-label span{font-weight:700;white-space:nowrap}.notification-progress{height:7px;border-radius:10px;background:#eaf1ef}.notification-progress .progress-bar{border-radius:10px;background:linear-gradient(90deg,#0aa979,#63d5ad)}
    .notification-insight{display:flex;gap:11px;margin-top:22px;padding:14px 16px;border:1px solid #e0f2e9;border-radius:13px;background:#f3fbf6;color:#536e62;font-size:13px}.notification-insight i{color:#07966c}.notification-empty-day{display:flex;align-items:center;gap:13px;padding:15px 0;color:#71869a}.notification-empty-day>span{display:grid;width:42px;height:42px;place-items:center;border-radius:13px;background:#f2f8f5;color:#0a9670;font-size:19px}.notification-empty-day strong{color:#28435a}.notification-empty-day p{margin:3px 0 0;font-size:12px}
    .notification-unread-count{padding:8px 11px;border-radius:999px;background:#edf8f3;color:#07815e;font-size:11px;font-weight:700;white-space:nowrap}.notification-filters{display:flex;gap:7px;margin-top:20px;padding-bottom:12px;border-bottom:1px solid #edf1f4;overflow-x:auto}.notification-filters a{padding:8px 13px;border-radius:9px;color:#71849a;text-decoration:none;font-size:12px;font-weight:700;white-space:nowrap}.notification-filters a.active,.notification-filters a:hover{background:#e9f8f1;color:#087e5c}

    .notification-list {
        max-height: 460px;
        overflow-y: auto;
        overflow-x: auto;
        padding-right: 6px;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }
    .notification-list::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .notification-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .notification-item {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 620px;
        padding: 17px 6px;
        border-bottom: 1px solid #edf1f4;
    }
    .notification-item.unread {
        background: linear-gradient(90deg,#f5fcf8,transparent);
        padding-left: 12px;
        padding-right: 12px;
    }
    .notification-item-icon {
        display: grid;
        flex: 0 0 40px;
        height: 40px;
        place-items: center;
        border-radius: 13px;
        background: #e8f8f1;
        color: #07835e;
        font-size: 16px;
    }
    .notification-item-content {
        flex: 1;
        min-width: 300px;
    }
    .notification-item-title {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .notification-item-title a {
        color: #203b53;
        text-decoration: none;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }
    .notification-item-title a:hover {
        color: #07835e;
    }
    .notification-new-dot {
        width: 7px;
        height: 7px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #09a978;
    }
    .notification-item-content p {
        margin: 4px 0;
        color: #75889b;
        font-size: 12px;
        white-space: nowrap;
    }
    .notification-item-content small {
        display: block;
        color: #9aa8b6;
        font-size: 10px;
        white-space: nowrap;
    }
    .notification-item-amount {
        color: #087e5c;
        font-size: 13px;
        white-space: nowrap;
        margin-left: auto;
    }
    .notification-item-actions {
        display: flex;
        flex-shrink: 0;
        gap: 5px;
    }
    .notification-view-button,.notification-delete-button{width:32px;height:32px;padding:0;border:1px solid #e5edf2;border-radius:9px;color:#6b8094}.notification-view-button:hover{background:#eaf8f2;color:#07835e}.notification-delete-button{color:#c36d6d}.notification-delete-button:hover{background:#fff0ef;color:#b94d4d}.notification-history-empty{display:flex;flex-direction:column;align-items:center;gap:6px;padding:45px 15px;text-align:center;color:#8293a5}.notification-history-empty>i{color:#9ab6a9;font-size:30px}.notification-history-empty strong{color:#355069}.notification-history-empty p{max-width:340px;margin:0;font-size:12px}.notification-pagination{margin-top:16px}.notification-detail-card{max-width:850px;margin:0 auto;padding:28px;border:1px solid #e5edf2;border-radius:20px;background:#fff;box-shadow:0 10px 28px #15334b08}.notification-detail-category{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:13px 0;border-bottom:1px solid #edf1f4}.notification-detail-category:last-child{border-bottom:0}.notification-detail-category strong{color:#243e55}.notification-detail-category span{color:#07835e;font-weight:750}

    @media(max-width:767.98px){
        .notification-hero{align-items:flex-start;flex-direction:column}
        .notification-hero h1{font-size:25px}
        .notification-summary-card,.notification-history-card{padding:19px 16px;border-radius:16px}
        .notification-section-heading{align-items:flex-start}
        .notification-unread-count{font-size:10px}
        .notification-filters{gap:4px}
        .notification-filters a{padding:8px 9px;font-size:11px}
    }
</style>
@endpush

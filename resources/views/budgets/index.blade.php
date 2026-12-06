@extends('layouts.app')

@section('title', 'Anggaran Bulanan')
@section('body-class', 'crud-layout')

@section('content')
<div class="budget-page">

    {{-- Header Anggaran Bulanan --}}
    <section class="budget-hero">
        <div class="budget-hero-left">
            <div class="budget-hero-icon">
                <i class="bi bi-calendar2-check"></i>
            </div>
            <div>
                <h1>Anggaran Bulanan</h1>
                <p>Atur batas pengeluaran dan pantau progresnya setiap bulan.</p>
            </div>
        </div>

        <div class="budget-hero-actions">
            <form method="GET" action="{{ route('anggaran.index') }}" class="budget-month-form">
                <div class="budget-month-select">
                    <i class="bi bi-calendar3"></i>
                    <select name="periode" class="form-select" onchange="this.form.submit()" aria-label="Pilih bulan anggaran">
                        @foreach($periodOptions as $option)
                            <option value="{{ $option['value'] }}" @selected($selectedPeriod === $option['value'])>
                                {{ $option['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>

            <button type="button" class="btn btn-crud-add" id="btnTambahAnggaran">
                <i class="bi bi-plus-lg"></i> Tambah Anggaran
            </button>
        </div>
    </section>

    {{-- 3 Kartu Ringkasan --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="budget-stat-card">
                <div class="budget-stat-icon icon-amber">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <span class="budget-stat-label">Total Anggaran</span>
                    <strong class="budget-stat-value">Rp{{ number_format($totalBudget, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="budget-stat-card">
                <div class="budget-stat-icon icon-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <span class="budget-stat-label">Total Terpakai</span>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <strong class="budget-stat-value">Rp{{ number_format($totalUsed, 0, ',', '.') }}</strong>
                        <span class="budget-percent-pill">{{ number_format($usedPercent, 1, ',', '.') }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="budget-stat-card">
                <div class="budget-stat-icon icon-purple">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <span class="budget-stat-label">Sisa Anggaran</span>
                    <strong class="budget-stat-value {{ $remainingBudget < 0 ? 'text-danger' : '' }}">
                        {{ $remainingBudget < 0 ? '-' : '' }}Rp{{ number_format(abs($remainingBudget), 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris Tengah: Progress Penggunaan & Notifikasi --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-8">
            <section class="budget-panel h-100">
                <h2 class="budget-panel-title">Progress Penggunaan Anggaran</h2>

                <div class="budget-progress-row">
                    <div class="progress budget-main-progress">
                        @php
                            $mainBarClass = $usedPercent >= 100 ? 'bg-danger' : ($usedPercent >= 80 ? 'bg-warning' : 'bg-emerald');
                        @endphp
                        <div class="progress-bar {{ $mainBarClass }}" style="width: {{ min(100, $usedPercent) }}%"></div>
                    </div>
                    <strong class="budget-main-percent">{{ number_format($usedPercent, 1, ',', '.') }}%</strong>
                </div>

                @if($totalBudget <= 0)
                    <div class="budget-status-banner status-neutral">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Belum ada anggaran pada bulan {{ $namaBulan[$selectedMonth] }} {{ $selectedYear }}. Klik Tambah Anggaran untuk mulai.</span>
                    </div>
                @elseif($usedPercent >= 100)
                    <div class="budget-status-banner status-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Pengeluaran sudah melebihi batas anggaran bulan ini!</span>
                    </div>
                @elseif($usedPercent >= 80)
                    <div class="budget-status-banner status-warning">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span>Pengeluaran mendekati batas anggaran ({{ number_format($usedPercent, 1, ',', '.') }}%).</span>
                    </div>
                @else
                    <div class="budget-status-banner status-safe">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Pengeluaran masih dalam batas aman</span>
                    </div>
                @endif
            </section>
        </div>

        <div class="col-12 col-lg-4">
            <section class="budget-panel h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="budget-notif-bell"><i class="bi bi-bell-fill"></i></span>
                        <h2 class="budget-panel-title mb-0">Notifikasi</h2>
                        @php
                            $alertBadge = $budgetAlerts->count() > 0 ? $budgetAlerts->count() : $unreadNotificationsCount;
                        @endphp
                        @if($alertBadge > 0)
                            <span class="budget-notif-badge">{{ $alertBadge }}</span>
                        @endif
                    </div>

                    @if($budgetAlerts->isNotEmpty())
                        @php $topAlert = $budgetAlerts->first(); @endphp
                        <div class="budget-notif-alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span>
                                Pengeluaran kategori {{ $topAlert['category_name'] }} sudah mencapai {{ number_format($topAlert['percent'], 0) }}% dari anggaran.
                            </span>
                        </div>
                    @elseif($latestNotification)
                        <div class="budget-notif-safe">
                            <i class="bi bi-info-circle-fill"></i>
                            <span>{{ $latestNotification->message }}</span>
                        </div>
                    @else
                        <div class="budget-notif-safe">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Semua kategori pengeluaran masih dalam batas aman.</span>
                        </div>
                    @endif
                </div>

                <div class="mt-3">
                    <a href="{{ route('notifikasi.index') }}" class="budget-detail-link">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </section>
        </div>
    </div>

    {{-- Baris Utama: Rincian Anggaran per Kategori & Grafik Pengeluaran vs Anggaran --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-7">
            <section class="budget-panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="budget-panel-title mb-0">Rincian Anggaran per Kategori</h2>
                    <span class="text-secondary small">{{ $namaBulan[$selectedMonth] }} {{ $selectedYear }}</span>
                </div>

                <div class="table-responsive">
                    <table class="table budget-detail-table">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Anggaran</th>
                                <th>Terpakai</th>
                                <th>Sisa</th>
                                <th>Progress</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($budgetRows as $row)
                                @php $budgetItem = $row['budget']; @endphp
                                <tr>
                                    <td>
                                        <div class="budget-category-cell">
                                            <span class="budget-category-icon">
                                                <i class="bi {{ $row['icon'] }}"></i>
                                            </span>
                                            <span class="fw-semibold">{{ $row['category_name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="text-nowrap">Rp{{ number_format($row['budget_amount'], 0, ',', '.') }}</td>
                                    <td class="text-nowrap">Rp{{ number_format($row['used_amount'], 0, ',', '.') }}</td>
                                    <td class="text-nowrap {{ $row['remaining_amount'] < 0 ? 'text-danger fw-semibold' : '' }}">
                                        {{ $row['remaining_amount'] < 0 ? '-' : '' }}Rp{{ number_format(abs($row['remaining_amount']), 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <div class="budget-row-progress">
                                            <div class="progress">
                                                <div class="progress-bar" style="width: {{ $row['bar_width'] }}%; background-color: {{ $row['bar_color'] }}"></div>
                                            </div>
                                            <span>{{ number_format($row['percent'], 0) }}%</span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="crud-action-group">
                                            <button
                                                type="button"
                                                class="btn btn-crud-edit btn-edit-budget"
                                                data-action="{{ route('anggaran.update', $budgetItem) }}"
                                                data-category-id="{{ $budgetItem->category_id }}"
                                                data-month="{{ $budgetItem->month }}"
                                                data-year="{{ $budgetItem->year }}"
                                                data-amount="{{ (float) $budgetItem->amount }}"
                                            >
                                                Edit
                                            </button>

                                            <form action="{{ route('anggaran.destroy', $budgetItem) }}" method="POST" data-confirm>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-crud-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-secondary">
                                        Belum ada anggaran untuk bulan {{ $namaBulan[$selectedMonth] }} {{ $selectedYear }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-5">
            <section class="budget-panel h-100">
                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
                    <h2 class="budget-panel-title mb-0">Grafik Pengeluaran vs Anggaran</h2>
                    <div class="budget-chart-legend">
                        <span><i class="legend-dot dot-expense"></i> Pengeluaran</span>
                        <span><i class="legend-dot dot-budget"></i> Anggaran</span>
                    </div>
                </div>

                @php
                    $maxMillions = (int) ceil($chartMax / 1000000);
                    $scaleMax = max(3, $maxMillions) * 1000000;
                    $yStep1 = ($scaleMax * 2 / 3) / 1000000;
                    $yStep2 = ($scaleMax * 1 / 3) / 1000000;
                @endphp

                <div class="budget-chart-wrap">
                    <div class="budget-chart-y">
                        <span>{{ $scaleMax / 1000000 }}jt</span>
                        <span>{{ number_format($yStep1, fmod($yStep1, 1) === 0.0 ? 0 : 1, ',', '.') }}jt</span>
                        <span>{{ number_format($yStep2, fmod($yStep2, 1) === 0.0 ? 0 : 1, ',', '.') }}jt</span>
                        <span>0</span>
                    </div>

                    <div class="budget-chart-bars-area">
                        <div class="budget-chart-grid">
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>

                        <div class="budget-chart-groups">
                            @forelse($chartData as $item)
                                @php
                                    $expenseHeight = $item['expense'] > 0 ? max(4, ($item['expense'] / $scaleMax) * 100) : 2;
                                    $budgetHeight = $item['budget'] > 0 ? max(4, ($item['budget'] / $scaleMax) * 100) : 2;
                                @endphp
                                <div class="budget-chart-group">
                                    <div class="budget-chart-pair">
                                        <div
                                            class="budget-bar bar-expense"
                                            style="height: {{ min(100, $expenseHeight) }}%"
                                            title="Pengeluaran: Rp{{ number_format($item['expense'], 0, ',', '.') }}"
                                        ></div>
                                        <div
                                            class="budget-bar bar-budget"
                                            style="height: {{ min(100, $budgetHeight) }}%"
                                            title="Anggaran: Rp{{ number_format($item['budget'], 0, ',', '.') }}"
                                        ></div>
                                    </div>
                                    <span class="budget-chart-label">{{ $item['label'] }}</span>
                                </div>
                            @empty
                                <div class="text-center text-secondary small w-100 align-self-center">
                                    Belum ada data grafik.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- Baris Bawah: Tips Mengelola Anggaran & Aktivitas Terakhir --}}
    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <section class="budget-tips-card h-100">
                <div class="budget-tips-left">
                    <div class="budget-tips-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <div>
                        <h2 class="budget-panel-title mb-1">Tips Mengelola Anggaran</h2>
                        <p class="mb-0 text-secondary">
                            Usahakan pengeluaran tidak melebihi 80% dari anggaran agar kondisi keuangan tetap sehat.
                        </p>
                    </div>
                </div>

                <div class="budget-tips-art" aria-hidden="true">
                    <i class="bi bi-calculator-fill"></i>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-5">
            <section class="budget-panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="budget-panel-title mb-0">Aktivitas Terakhir</h2>
                    <a href="{{ route('transaksi.index') }}" class="budget-detail-link">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                @forelse($recentActivities as $activity)
                    <div class="budget-activity-item">
                        <div class="d-flex align-items-center gap-3">
                            <span class="budget-activity-plus"><i class="bi bi-plus-lg"></i></span>
                            <div>
                                <div class="fw-semibold text-dark small">
                                    Anggaran {{ $activity->category->name }}
                                    {{ $activity->updated_at->gt($activity->created_at) ? 'diperbarui' : 'ditambahkan' }}
                                </div>
                                <small class="text-secondary">
                                    {{ $activity->updated_at->timezone('Asia/Jakarta')->format('d M Y · H:i') }}
                                </small>
                            </div>
                        </div>
                        <span class="budget-activity-amount">
                            Rp{{ number_format($activity->amount, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">Belum ada aktivitas anggaran.</p>
                @endforelse
            </section>
        </div>
    </div>

</div>

{{-- Modal Tambah & Edit Anggaran --}}
<div class="modal fade crud-modal" id="budgetModal" tabindex="-1" aria-labelledby="budgetModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="budgetForm" method="POST" action="{{ route('anggaran.store') }}">
                @csrf
                <input type="hidden" name="_method" id="budgetMethod" value="POST">
                <input type="hidden" name="modal_mode" id="budgetModalMode" value="{{ old('modal_mode', 'create') }}">
                <input type="hidden" name="edit_action" id="budgetEditAction" value="{{ old('edit_action') }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="budgetModalTitle">Tambah Anggaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="budgetCategoryId" class="form-label">Kategori Pengeluaran</label>
                        <select id="budgetCategoryId" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Pilih kategori pengeluaran</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="budgetMonth" class="form-label">Bulan</label>
                            <select id="budgetMonth" name="month" class="form-select @error('month') is-invalid @enderror" required>
                                @foreach($namaBulan as $num => $label)
                                    <option value="{{ $num }}" @selected((int) old('month', $selectedMonth) === $num)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('month')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6">
                            <label for="budgetYear" class="form-label">Tahun</label>
                            <input
                                type="number"
                                id="budgetYear"
                                name="year"
                                min="2000"
                                max="2100"
                                class="form-control @error('year') is-invalid @enderror"
                                value="{{ old('year', $selectedYear) }}"
                                required
                            >
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="budgetAmount" class="form-label">Nominal Anggaran (Rp)</label>
                        <input
                            type="number"
                            id="budgetAmount"
                            name="amount"
                            min="1"
                            step="any"
                            placeholder="Contoh: 1000000"
                            class="form-control @error('amount') is-invalid @enderror"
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
                    <button type="submit" class="btn btn-modal-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .budget-page {
        max-width: 1280px;
        margin: 0 auto;
    }

    .budget-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 22px 26px;
        margin-bottom: 18px;
        border-radius: 16px;
        border: 1px solid #d9efe6;
        background: linear-gradient(105deg, #ffffff 35%, #d6f4e8 100%);
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    .budget-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        border-radius: 50%;
        background: rgba(16, 185, 129, 0.08);
        right: -50px;
        top: -80px;
        pointer-events: none;
    }

    .budget-hero-left {
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        z-index: 1;
    }

    .budget-hero-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: #e6f8f1;
        color: #07966f;
        display: grid;
        place-items: center;
        font-size: 26px;
        flex-shrink: 0;
    }

    .budget-hero h1 {
        margin: 0 0 3px;
        font-size: 24px;
        font-weight: 700;
        color: #132d48;
    }

    .budget-hero p {
        margin: 0;
        font-size: 13px;
        color: #64748b;
    }

    .budget-hero-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
        z-index: 1;
        flex-wrap: wrap;
    }

    .budget-month-select {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #dbe5ec;
        border-radius: 10px;
        padding: 4px 10px 4px 12px;
        color: #475569;
    }

    .budget-month-select .form-select {
        border: none;
        min-height: 32px;
        padding: 2px 26px 2px 4px;
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        background-color: transparent;
        box-shadow: none;
    }

    .budget-stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        background: #ffffff;
        border: 1px solid #e5ebf1;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        height: 100%;
    }

    .budget-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: grid;
        place-items: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .icon-amber {
        background: #fef3c7;
        color: #b45309;
    }

    .icon-green {
        background: #dcfce7;
        color: #16a34a;
    }

    .icon-purple {
        background: #ede9fe;
        color: #6d28d9;
    }

    .budget-stat-label {
        display: block;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 2px;
    }

    .budget-stat-value {
        font-size: 22px;
        font-weight: 800;
        color: #132d48;
    }

    .budget-percent-pill {
        background: #dcfce7;
        color: #07835e;
        font-size: 12px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
    }

    .budget-panel {
        background: #ffffff;
        border: 1px solid #e5ebf1;
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .budget-panel-title {
        font-size: 16px;
        font-weight: 700;
        color: #132d48;
        margin: 0 0 14px;
    }

    .budget-progress-row {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 14px;
    }

    .budget-main-progress {
        flex: 1;
        height: 14px;
        border-radius: 999px;
        background: #e2e8f0;
    }

    .budget-main-progress .progress-bar {
        border-radius: 999px;
    }

    .bg-emerald {
        background-color: #0ea57a;
    }

    .budget-main-percent {
        font-size: 20px;
        font-weight: 800;
        color: #132d48;
        white-space: nowrap;
    }

    .budget-status-banner {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
    }

    .status-safe {
        background: #e8f8f0;
        color: #0c7454;
    }

    .status-warning {
        background: #fffbeb;
        color: #b45309;
    }

    .status-danger {
        background: #fef2f2;
        color: #b91c1c;
    }

    .status-neutral {
        background: #f1f5f9;
        color: #475569;
    }

    .budget-notif-bell {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #fee2e2;
        color: #ef4444;
        display: grid;
        place-items: center;
        font-size: 14px;
    }

    .budget-notif-badge {
        background: #ef4444;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 999px;
    }

    .budget-notif-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #fee2e2;
        color: #991b1b;
        font-size: 13px;
    }

    .budget-notif-alert i {
        color: #dc2626;
        font-size: 16px;
        margin-top: 2px;
    }

    .budget-notif-safe {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #ecfdf5;
        color: #065f46;
        font-size: 13px;
    }

    .budget-detail-link {
        color: #2563eb;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .budget-detail-link:hover {
        text-decoration: underline;
    }

    .budget-detail-table {
        margin-bottom: 0;
    }

    .budget-detail-table thead th {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 8px;
        background: transparent;
    }

    .budget-detail-table tbody td {
        padding: 12px 8px;
        font-size: 13px;
        color: #1e293b;
        border-color: #f1f5f9;
        vertical-align: middle;
    }

    .budget-category-cell {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .budget-category-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #eef6ff;
        color: #0284c7;
        display: grid;
        place-items: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .budget-row-progress {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 105px;
    }

    .budget-row-progress .progress {
        flex: 1;
        height: 8px;
        border-radius: 999px;
        background: #e2e8f0;
    }

    .budget-row-progress span {
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        min-width: 34px;
        text-align: right;
    }

    .budget-chart-legend {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 12px;
        color: #64748b;
    }

    .legend-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 4px;
    }

    .dot-expense {
        background: #14b88a;
    }

    .dot-budget {
        background: #cdeee4;
    }

    .budget-chart-wrap {
        display: grid;
        grid-template-columns: 36px 1fr;
        gap: 10px;
        height: 195px;
        padding-top: 8px;
    }

    .budget-chart-y {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding-bottom: 24px;
        font-size: 11px;
        color: #64748b;
        text-align: right;
    }

    .budget-chart-bars-area {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }

    .budget-chart-grid {
        position: absolute;
        inset: 0 0 24px 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        pointer-events: none;
    }

    .budget-chart-grid div {
        border-top: 1px dashed #e2e8f0;
    }

    .budget-chart-groups {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-around;
        align-items: flex-end;
        height: 100%;
    }

    .budget-chart-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
        flex: 1;
    }

    .budget-chart-pair {
        flex: 1;
        width: 100%;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 6px;
        padding: 0 4px;
    }

    .budget-bar {
        width: 18px;
        border-radius: 5px 5px 0 0;
        transition: height .2s ease;
    }

    .bar-expense {
        background: #14b88a;
    }

    .bar-budget {
        background: #cdeee4;
    }

    .budget-chart-label {
        height: 24px;
        padding-top: 6px;
        font-size: 12px;
        color: #64748b;
    }

    .budget-tips-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 22px;
        background: #ffffff;
        border: 1px solid #e5ebf1;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .budget-tips-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .budget-tips-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #dcfce7;
        color: #07966f;
        display: grid;
        place-items: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .budget-tips-art {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: #f0fdf4;
        color: #16a34a;
        display: grid;
        place-items: center;
        font-size: 28px;
        flex-shrink: 0;
    }

    .budget-activity-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .budget-activity-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .budget-activity-plus {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #dcfce7;
        color: #07966f;
        display: grid;
        place-items: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .budget-activity-amount {
        background: #e8f8f0;
        color: #07825e;
        font-size: 12px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 8px;
        white-space: nowrap;
    }

    @media (max-width: 767px) {
        .budget-hero {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    const budgetModalEl = document.getElementById('budgetModal');
    const budgetModal = new bootstrap.Modal(budgetModalEl);
    const budgetForm = document.getElementById('budgetForm');
    const budgetMethod = document.getElementById('budgetMethod');
    const budgetModalMode = document.getElementById('budgetModalMode');
    const budgetEditAction = document.getElementById('budgetEditAction');
    const budgetModalTitle = document.getElementById('budgetModalTitle');

    const inputCategory = document.getElementById('budgetCategoryId');
    const inputMonth = document.getElementById('budgetMonth');
    const inputYear = document.getElementById('budgetYear');
    const inputAmount = document.getElementById('budgetAmount');

    // Buka modal untuk tambah anggaran baru
    document.getElementById('btnTambahAnggaran').addEventListener('click', function () {
        budgetForm.action = "{{ route('anggaran.store') }}";
        budgetMethod.value = 'POST';
        budgetModalMode.value = 'create';
        budgetEditAction.value = '';
        budgetModalTitle.textContent = 'Tambah Anggaran';

        inputCategory.value = '';
        inputMonth.value = "{{ $selectedMonth }}";
        inputYear.value = "{{ $selectedYear }}";
        inputAmount.value = '';

        budgetModal.show();
    });

    // Buka modal untuk edit anggaran yang dipilih
    document.querySelectorAll('.btn-edit-budget').forEach(function (button) {
        button.addEventListener('click', function () {
            budgetForm.action = this.dataset.action;
            budgetMethod.value = 'PUT';
            budgetModalMode.value = 'edit';
            budgetEditAction.value = this.dataset.action;
            budgetModalTitle.textContent = 'Edit Anggaran';

            inputCategory.value = this.dataset.categoryId;
            inputMonth.value = this.dataset.month;
            inputYear.value = this.dataset.year;
            inputAmount.value = this.dataset.amount;

            budgetModal.show();
        });
    });

    // Jika validasi form modal gagal, tampilkan ulang modal
    @if($errors->any() && old('modal_mode'))
        if ("{{ old('modal_mode') }}" === 'edit' && "{{ old('edit_action') }}") {
            budgetForm.action = "{{ old('edit_action') }}";
            budgetMethod.value = 'PUT';
            budgetModalTitle.textContent = 'Edit Anggaran';
        }
        budgetModal.show();
    @endif
</script>
@endpush

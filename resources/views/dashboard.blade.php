@extends('layouts.app')

@section('title', 'Dashboard')
@section('body-class', 'dashboard-layout')

@section('content')
<div class="dashboard-page">
    <div class="dashboard-heading d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan kondisi keuangan Anda</p>
        </div>
        <form method="GET" action="{{ route('dashboard') }}" class="dashboard-period-form d-flex align-items-end flex-wrap gap-2">
            <div>
                <label for="dashboardMonth" class="form-label mb-1">Ringkasan keuangan · bulan</label>
                <input type="month" id="dashboardMonth" name="month" class="form-control form-control-sm" value="{{ $selectedMonth }}" required>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </form>
    </div>

    <div class="row dashboard-stats">
        <div class="col-12 col-md-6 col-xl-3"><article class="card-soft stat-card">
            <span class="stat-icon icon-green"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="stat-label">Total Pemasukan</div><div class="stat-number">Rp{{ number_format($income, 0, ',', '.') }}</div>
            <div class="stat-foot">
                @if($previousIncome > 0)
                    {{ $incomeTrend }} {{ number_format(abs(($income - $previousIncome) / $previousIncome * 100), 1, ',', '.') }}% dari bulan lalu
                @else
                    Belum ada pemasukan bulan lalu
                @endif
            </div>
        </article></div>
        <div class="col-12 col-md-6 col-xl-3"><article class="card-soft stat-card">
            <span class="stat-icon icon-red"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7 7 10 10M16 17H7V8" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="stat-label">Total Pengeluaran</div><div class="stat-number">Rp{{ number_format($expense, 0, ',', '.') }}</div>
            <div class="stat-foot">
                @if($previousExpense > 0)
                    {{ $expenseTrend }} {{ number_format(abs(($expense - $previousExpense) / $previousExpense * 100), 1, ',', '.') }}% dari bulan lalu
                @else
                    Belum ada pengeluaran bulan lalu
                @endif
            </div>
        </article></div>
        <div class="col-12 col-md-6 col-xl-3"><article class="card-soft stat-card">
            <span class="stat-icon icon-blue"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v18M7 6h10M7 6l-4 8h8L7 6Zm10 0-4 8h8l-4-8ZM5 18h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="stat-label">Pendapatan Bersih</div><div class="stat-number">Rp{{ number_format($net, 0, ',', '.') }}</div>
            <div class="stat-foot">{{ $netTrend }} Rp{{ number_format(abs($netChange), 0, ',', '.') }} dari bulan lalu</div>
        </article></div>
        <div class="col-12 col-md-6 col-xl-3"><article class="card-soft stat-card">
            <span class="stat-icon icon-green"><i class="bi bi-wallet2"></i></span>
            <div class="stat-label">Total Anggaran</div><div class="stat-number">Rp{{ number_format($totalBudget, 0, ',', '.') }}</div><div class="stat-foot">Untuk periode yang dipilih</div>
        </article></div>
    </div>

    <div class="row dashboard-panels">
        <div class="col-12 col-xl-6">
            <section class="card-soft section-card dashboard-panel dashboard-chart-panel">
            <div class="panel-heading dashboard-chart-heading">
                <h2 class="section-title"><span class="panel-symbol"><svg viewBox="0 0 16 16" width="15" height="15" fill="none" aria-hidden="true"><path d="M2 14h12M4 12V8m4 4V4m4 8V6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span> Pemasukan &amp; Pengeluaran</h2>
                <div class="dashboard-chart-year">
                    <span>Tahun grafik</span>
                    <strong>{{ $selectedChartYear }}</strong>
                </div>
            </div>
            <div class="legend dashboard-chart-legend"><span></span>Pemasukan <span class="orange"></span>Pengeluaran</div>
            @php $maximum = 25000000; @endphp
            <div class="finance-chart">
                <div class="chart-scale">
                    <span>25 jt</span>
                    <span>18,75 jt</span>
                    <span>12,5 jt</span>
                    <span>6,25 jt</span>
                    <span>0 jt</span>
                </div>
                <div class="chart-main"><div class="chart-guides"><i></i><i></i><i></i><i></i></div>
                    @foreach($chartMonths as $month)
                        @php
                            $incomeHeight = min(100, max(2, ((float) $month['income'] / $maximum) * 100));
                            $expenseHeight = min(100, max(2, ((float) $month['expense'] / $maximum) * 100));
                            $incomeInMillions = (float) $month['income'] / 1000000;
                            $expenseInMillions = (float) $month['expense'] / 1000000;
                            $incomeDecimals = floor($incomeInMillions) === $incomeInMillions ? 0 : 1;
                            $expenseDecimals = floor($expenseInMillions) === $expenseInMillions ? 0 : ($expenseInMillions < 1 ? 2 : 1);
                        @endphp
                        <div class="chart-month">
                            <div class="chart-bars">
                                <div class="bar-column"><span class="bar-value" style="bottom:calc({{ $incomeHeight }}% + 3px)">{{ number_format($incomeInMillions, $incomeDecimals, ',', '.') }} jt</span><div class="bar income-bar" style="height:{{ $incomeHeight }}%"></div></div>
                                <div class="bar-column"><span class="bar-value" style="bottom:calc({{ $expenseHeight }}% + 3px)">{{ number_format($expenseInMillions, $expenseDecimals, ',', '.') }} jt</span><div class="bar expense-bar" style="height:{{ $expenseHeight }}%"></div></div>
                            </div>
                            <span class="month-name">{{ $month['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            </section>

            <section class="card-soft section-card dashboard-panel calendar-panel">
                <div class="panel-heading calendar-heading">
                    <h2 class="section-title">Kalender transaksi</h2>
                    <div class="calendar-navigation">
                        <a href="{{ route('dashboard', ['month' => $previousCalendarMonth]) }}" aria-label="Bulan sebelumnya">&lsaquo;</a>
                        <strong>{{ $calendarMonthLabel }}</strong>
                        <a href="{{ route('dashboard', ['month' => $nextCalendarMonth]) }}" aria-label="Bulan berikutnya">&rsaquo;</a>
                    </div>
                </div>
                <div class="calendar-grid calendar-weekdays" aria-hidden="true">
                    @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $weekday)
                        <span>{{ $weekday }}</span>
                    @endforeach
                </div>
                <div class="calendar-grid calendar-days">
                    @foreach($calendarCells as $day)
                        @if($day === null)
                            <span class="calendar-day calendar-empty" aria-hidden="true"></span>
                        @else
                            @php
                                $calendarDate = sprintf('%s-%02d', $selectedMonth, $day);
                                $dayTransactionCount = $calendarTransactionCounts->get($day, 0);
                            @endphp
                            <a
                                href="{{ route('transaksi.index', ['start_date' => $calendarDate, 'end_date' => $calendarDate]) }}"
                                class="calendar-day {{ $calendarDate === $today ? 'is-today' : '' }}"
                                aria-label="{{ $calendarDate }}: {{ $dayTransactionCount }} transaksi"
                                title="{{ $dayTransactionCount }} transaksi"
                            >
                                <span>{{ $day }}</span>
                                @if($dayTransactionCount > 0)
                                    <span class="calendar-count">{{ $dayTransactionCount }} transaksi</span>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-6"><section class="card-soft section-card dashboard-panel dashboard-recent-panel">
            <div class="panel-heading"><h2 class="section-title"><span class="panel-symbol"><svg viewBox="0 0 16 16" width="15" height="15" fill="none" aria-hidden="true"><path d="M6 3h8M6 8h8M6 13h8M2 3h.1M2 8h.1M2 13h.1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span> Transaksi Terbaru</h2><a href="{{ route('transaksi.index') }}" class="see-all">Lihat Semua &#8594;</a></div>
            <div class="table-responsive">
                <table class="table dashboard-table">
                    <thead>
                        <tr><th>Tanggal</th><th>Nama Akun</th><th>Keterangan</th><th class="text-end">Nominal</th></tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            @php $transactionAmount = $transaction->credit > 0 ? $transaction->credit : $transaction->debit; @endphp
                            <tr>
                                <td data-label="Tanggal" class="text-nowrap">{{ $transaction->transaction_date->format('j M Y') }}</td>
                                <td data-label="Nama akun">{{ $transaction->account->name }}</td>
                                <td data-label="Keterangan" class="description-cell">{{ $transaction->description }}</td>
                                <td data-label="Nominal" class="text-end text-nowrap">Rp{{ number_format($transactionAmount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr class="dashboard-empty-row"><td colspan="4" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section></div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .dashboard-chart-heading {
        height: auto;
        flex-wrap: wrap;
    }

    .dashboard-chart-year,
    .calendar-navigation {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .dashboard-chart-year {
        color: #50657a;
        font-size: 11px;
        white-space: nowrap;
    }

    .dashboard-chart-year strong {
        padding: 5px 9px;
        border-radius: 7px;
        background: #eaf7f1;
        color: #087c5b;
        font-size: 13px;
    }

    .dashboard-chart-legend {
        margin-top: 6px;
        margin-bottom: 12px;
    }

    .finance-chart {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        overflow-x: auto;
        overflow-y: auto;
        padding-top: 12px;
        padding-right: 6px;
    }

    .finance-chart .chart-scale {
        flex-shrink: 0;
        min-width: 48px;
        white-space: nowrap;
        text-align: right;
    }

    .finance-chart .chart-scale span {
        white-space: nowrap;
    }

    .finance-chart .chart-main {
        flex: 1;
        min-width: 520px;
    }

    body.dashboard-layout .dashboard-panels .dashboard-panel {
        min-height: 0;
    }

    body.dashboard-layout .dashboard-chart-panel .finance-chart {
        height: 205px;
    }

    body.dashboard-layout .dashboard-chart-panel .chart-scale {
        height: 165px;
    }

    body.dashboard-layout .dashboard-chart-panel .chart-main {
        height: 205px;
    }

    body.dashboard-layout .dashboard-chart-panel .chart-bars {
        height: 165px;
    }

    .finance-chart .month-name {
        display: block;
        margin-top: 6px;
        line-height: 1.2;
    }

    .calendar-panel {
        margin-top: 14px;
        min-height: 0 !important;
    }

    .calendar-heading {
        height: auto;
        margin-bottom: 12px;
    }

    .calendar-navigation a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border: 1px solid #dce8e2;
        border-radius: 7px;
        color: #087c5b;
        font-size: 20px;
        line-height: 1;
        text-decoration: none;
    }

    .calendar-navigation a:hover {
        background: #edf8f3;
    }

    .calendar-navigation strong {
        min-width: 120px;
        color: #263b32;
        font-size: 13px;
        text-align: center;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 5px;
    }

    .calendar-weekdays {
        margin-bottom: 5px;
        color: #718078;
        font-size: 11px;
        font-weight: 600;
        text-align: center;
    }

    .calendar-day {
        display: flex;
        min-height: 34px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px solid #edf1ef;
        border-radius: 8px;
        color: #34443d;
        font-size: 12px;
        text-decoration: none;
    }

    a.calendar-day:hover {
        border-color: #9bd5bb;
        background: #f2faf6;
        color: #087c5b;
    }

    .calendar-day.is-today {
        border-color: #07966f;
        background: #eaf7f1;
        color: #087c5b;
        font-weight: 700;
    }

    .calendar-day.calendar-empty {
        border-color: transparent;
    }

    .calendar-count {
        color: #07966f;
        font-size: 9px;
        font-weight: 500;
    }

    @media (max-width: 575px) {
        .calendar-grid {
            gap: 3px;
        }

        .calendar-day {
            min-height: 31px;
            border-radius: 6px;
        }

        .calendar-count {
            font-size: 8px;
        }

        body.dashboard-layout .dashboard-recent-panel .panel-heading {
            height: auto;
            flex-wrap: wrap;
            gap: 8px;
        }

        body.dashboard-layout .dashboard-recent-panel .table-responsive {
            overflow: visible;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table,
        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody {
            display: block;
            width: 100%;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table {
            margin-bottom: 0;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table thead {
            display: none;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody tr:not(.dashboard-empty-row) {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 8px 12px;
            padding: 12px 0;
            border-bottom: 1px solid #eef2f6;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody td {
            display: block;
            min-width: 0;
            padding: 0;
            border: 0;
            font-size: 12px;
            line-height: 1.35;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody td::before {
            display: block;
            margin-bottom: 3px;
            color: #71839a;
            content: attr(data-label);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody td:nth-child(1) {
            grid-column: 1;
            grid-row: 1;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody td:nth-child(2) {
            grid-column: 1 / -1;
            grid-row: 2;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody td:nth-child(3) {
            grid-column: 1 / -1;
            grid-row: 3;
            overflow-wrap: anywhere;
            white-space: normal;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody td:nth-child(4) {
            grid-column: 2;
            grid-row: 1;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody tr.dashboard-empty-row {
            display: block;
            border: 0;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody tr.dashboard-empty-row td {
            padding: 16px 0 !important;
            text-align: center;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table tbody tr.dashboard-empty-row td::before {
            content: none;
        }
    }

    @media (min-width: 576px) {
        body.dashboard-layout .dashboard-recent-panel .dashboard-table {
            width: 100%;
            table-layout: fixed;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table th:nth-child(1) {
            width: 17%;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table th:nth-child(2) {
            width: 22%;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table th:nth-child(3) {
            width: 37%;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table th:nth-child(4) {
            width: 24%;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table th:nth-child(2),
        body.dashboard-layout .dashboard-recent-panel .dashboard-table td:nth-child(2) {
            padding-right: 18px;
        }

        body.dashboard-layout .dashboard-recent-panel .dashboard-table th:nth-child(3),
        body.dashboard-layout .dashboard-recent-panel .dashboard-table td:nth-child(3) {
            padding-left: 18px;
        }
    }
</style>
@endpush

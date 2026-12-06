@extends('layouts.app')

@section('title', 'Dashboard')
@section('body-class', 'dashboard-layout')

@section('content')
<div class="dashboard-page">
    <div class="dashboard-heading">
        <h1>Dashboard</h1>
        <p>Ringkasan kondisi keuangan Anda</p>
    </div>

    <div class="row dashboard-stats">
        <div class="col-12 col-md-6 col-xl-3"><article class="card-soft stat-card">
            <span class="stat-icon icon-green"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="stat-label">Total Pemasukan</div><div class="stat-number">Rp{{ number_format($income, 0, ',', '.') }}</div><div class="stat-foot">&#8593; +12% dari bulan lalu</div>
        </article></div>
        <div class="col-12 col-md-6 col-xl-3"><article class="card-soft stat-card">
            <span class="stat-icon icon-red"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7 7 10 10M16 17H7V8" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="stat-label">Total Pengeluaran</div><div class="stat-number">Rp{{ number_format($expense, 0, ',', '.') }}</div><div class="stat-foot">&#8593; +5% dari bulan lalu</div>
        </article></div>
        <div class="col-12 col-md-6 col-xl-3"><article class="card-soft stat-card">
            <span class="stat-icon icon-blue"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v18M7 6h10M7 6l-4 8h8L7 6Zm10 0-4 8h8l-4-8ZM5 18h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="stat-label">Pendapatan Bersih</div><div class="stat-number">Rp{{ number_format($net, 0, ',', '.') }}</div><div class="stat-foot">&#8593; +14% dari bulan lalu</div>
        </article></div>
        <div class="col-12 col-md-6 col-xl-3"><article class="card-soft stat-card">
            <span class="stat-icon icon-green"><i class="bi bi-wallet2"></i></span>
            <div class="stat-label">Anggaran Bulan Ini</div><div class="stat-number">Rp{{ number_format($totalBudget, 0, ',', '.') }}</div><div class="stat-foot">Batas pengeluaran kategori</div>
        </article></div>
    </div>

    <div class="row dashboard-panels">
        <div class="col-6"><section class="card-soft section-card dashboard-panel h-100">
            <div class="panel-heading"><h2 class="section-title"><span class="panel-symbol"><svg viewBox="0 0 16 16" width="15" height="15" fill="none" aria-hidden="true"><path d="M2 14h12M4 12V8m4 4V4m4 8V6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span> Grafik Keuangan Bulanan</h2><div class="legend"><span></span>Pemasukan <span class="orange"></span>Pengeluaran</div></div>
            @php $maximum = max(20000000, (float) $months->max('income'), (float) $months->max('expense')); @endphp
            <div class="finance-chart">
                <div class="chart-scale"><span>{{ number_format($maximum / 1000000, 0, ',', '.') }} jt</span><span>{{ number_format($maximum * .75 / 1000000, 0, ',', '.') }} jt</span><span>{{ number_format($maximum * .5 / 1000000, 0, ',', '.') }} jt</span><span>{{ number_format($maximum * .25 / 1000000, 0, ',', '.') }} jt</span><span>0 jt</span></div>
                <div class="chart-main"><div class="chart-guides"><i></i><i></i><i></i><i></i></div>
                    @forelse($months as $month)
                        @php
                            $incomeHeight = max(2, ((float) $month->income / $maximum) * 100);
                            $expenseHeight = max(2, ((float) $month->expense / $maximum) * 100);
                            $incomeInMillions = (float) $month->income / 1000000;
                            $expenseInMillions = (float) $month->expense / 1000000;
                            $incomeDecimals = floor($incomeInMillions) === $incomeInMillions ? 0 : 1;
                            $expenseDecimals = floor($expenseInMillions) === $expenseInMillions ? 0 : ($expenseInMillions < 1 ? 2 : 1);
                        @endphp
                        <div class="chart-month">
                            <div class="chart-bars">
                                <div class="bar-column"><span class="bar-value" style="bottom:calc({{ $incomeHeight }}% + 3px)">{{ number_format($incomeInMillions, $incomeDecimals, ',', '.') }} jt</span><div class="bar income-bar" style="height:{{ $incomeHeight }}%"></div></div>
                                <div class="bar-column"><span class="bar-value" style="bottom:calc({{ $expenseHeight }}% + 3px)">{{ number_format($expenseInMillions, $expenseDecimals, ',', '.') }} jt</span><div class="bar expense-bar" style="height:{{ $expenseHeight }}%"></div></div>
                            </div>
                            <span class="month-name">{{ date('M Y', strtotime($month->month.'-01')) }}</span>
                        </div>
                    @empty
                        <div class="empty-state chart-empty">Belum ada transaksi untuk dibuat grafik.</div>
                    @endforelse
                </div>
            </div>
        </section></div>

        <div class="col-6"><section class="card-soft section-card dashboard-panel h-100">
            <div class="panel-heading"><h2 class="section-title"><span class="panel-symbol"><svg viewBox="0 0 16 16" width="15" height="15" fill="none" aria-hidden="true"><path d="M6 3h8M6 8h8M6 13h8M2 3h.1M2 8h.1M2 13h.1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span> Transaksi Terbaru</h2><a href="{{ route('transaksi.index') }}" class="see-all">Lihat Semua &#8594;</a></div>
            <div class="table-responsive"><table class="table dashboard-table"><thead><tr><th>Tanggal</th><th>COA</th><th>Deskripsi</th><th class="text-end">Jumlah</th></tr></thead><tbody>
            @forelse($transactions as $transaction)
                @php $transactionAmount = $transaction->credit > 0 ? $transaction->credit : $transaction->debit; @endphp
                <tr><td class="text-nowrap">{{ $transaction->transaction_date->format('j M Y') }}</td><td>{{ $transaction->account->code }}</td><td class="description-cell">{{ $transaction->description }}</td><td class="text-end text-nowrap">Rp{{ number_format($transactionAmount, 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody></table></div>
        </section></div>
    </div>
</div>
@endsection


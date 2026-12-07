@extends('layouts.app')

@section('title', 'Laporan Profit/Loss')

@section('content')
<div class="page-head">
    <div>
        <h1>Laporan Profit/Loss</h1>
        <p>Ringkasan pemasukan, pengeluaran, dan pendapatan bersih untuk periode terpilih.</p>
    </div>
</div>

<div class="report-grid">
    <aside class="card-soft report-visual">
        <svg viewBox="0 0 220 180" fill="none" role="img" aria-label="Gambar ringkasan laporan">
            <circle cx="110" cy="91" r="77" fill="#E2F8EF"/>
            <path d="M59 29h73l31 31v91H59V29Z" fill="white" stroke="#B8DDD3" stroke-width="3"/>
            <path d="M132 29v31h31" fill="#DFF8EF" stroke="#B8DDD3" stroke-width="3" stroke-linejoin="round"/>
            <path d="M77 119V91h15v28m10 0V74h15v45m10 0V58h15v61" fill="#16B98A"/>
            <path d="M76 132h55" stroke="#B6D9D0" stroke-width="4" stroke-linecap="round"/>
            <circle cx="151" cy="126" r="23" fill="#08A879"/><path d="m141 126 7 7 13-15" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M45 63c8-12 17-15 26-12-1 12-10 19-21 19m-2-9c10 5 15 13 16 24" stroke="#60CDAA" stroke-width="3" stroke-linecap="round"/>
        </svg>
        <h2>Laporan keuangan Anda siap!</h2>
        <p>Periksa pemasukan dan pengeluaran bulanan, lalu unduh laporannya untuk dibuka melalui Excel.</p>
    </aside>

    <section class="card-soft report-table-card">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-3">
            <div>
                <h2 class="section-title">Ringkasan laba rugi</h2>
                <div class="section-subtitle">
                    Periode {{ date('M Y', strtotime($months->first().'-01')) }} – {{ date('M Y', strtotime($selectedMonth.'-01')) }} · Rupiah
                </div>
            </div>
            <form method="GET" action="{{ route('laporan.index') }}" class="report-filter d-flex align-items-end flex-wrap gap-2">
                <div>
                    <label for="bulan">Bulan akhir</label>
                    <input type="month" id="bulan" name="bulan" class="form-control form-control-sm" value="{{ $selectedMonth }}" required>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        @foreach($months as $month)
                            <th class="text-end text-nowrap">{{ date('M Y', strtotime($month.'-01')) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-success fw-bold">
                        <td colspan="{{ $columnCount }}">PEMASUKAN</td>
                    </tr>
                    @foreach($rows->where('type', 'income') as $row)
                        <tr>
                            <td>{{ $row['name'] }}</td>
                            @foreach($months as $month)
                                <td class="text-end text-nowrap">Rp{{ number_format($row['months'][$month], 0, ',', '.') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr class="table-success fw-bold">
                        <td>Total Pemasukan</td>
                        @foreach($months as $month)
                            <td class="text-end text-nowrap">Rp{{ number_format($totals[$month]['income'], 0, ',', '.') }}</td>
                        @endforeach
                    </tr>

                    <tr class="table-warning fw-bold">
                        <td colspan="{{ $columnCount }}">PENGELUARAN</td>
                    </tr>
                    @foreach($rows->where('type', 'expense') as $row)
                        <tr>
                            <td>{{ $row['name'] }}</td>
                            @foreach($months as $month)
                                <td class="text-end text-nowrap">Rp{{ number_format($row['months'][$month], 0, ',', '.') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr class="table-warning fw-bold">
                        <td>Total Pengeluaran</td>
                        @foreach($months as $month)
                            <td class="text-end text-nowrap">Rp{{ number_format($totals[$month]['expense'], 0, ',', '.') }}</td>
                        @endforeach
                    </tr>

                    <tr class="table-primary fw-bold">
                        <td>Net Income</td>
                        @foreach($months as $month)
                            <td class="text-end text-nowrap">Rp{{ number_format($totals[$month]['net'], 0, ',', '.') }}</td>
                        @endforeach
                    </tr>
                    @if($rows->isEmpty())
                        <tr>
                            <td colspan="{{ $columnCount }}" class="text-center text-secondary py-4">Belum ada kategori atau transaksi untuk laporan.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mt-3">
            <span class="form-text">Angka dihitung dari transaksi yang tersimpan di database.</span>
            <button type="button" id="downloadExcel" class="btn btn-primary px-3">↓ Export Excel</button>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.min.js"></script>
<script>
document.getElementById('downloadExcel').addEventListener('click', function () {
    if (!window.XLSX) {
        alert('Pustaka Excel belum termuat. Periksa koneksi internet, lalu coba lagi.');
        return;
    }

    const rows = @js($exportRows);
    const columnCount = @js($columnCount);
    const lastColumn = columnCount - 1;
    const worksheet = XLSX.utils.aoa_to_sheet(rows);
    const workbook = XLSX.utils.book_new();
    const border = { bottom: { style: 'thin', color: { rgb: 'E7EDF2' } } };
    const moneyFormat = '"Rp" #,##0';
    const ordinaryStyle = { font: { name: 'Calibri', sz: 11, color: { rgb: '243B53' } }, alignment: { vertical: 'center' }, border: border };
    const moneyStyle = { ...ordinaryStyle, alignment: { horizontal: 'right', vertical: 'center' }, numFmt: moneyFormat };
    const merges = [
        { s: { r: 0, c: 0 }, e: { r: 0, c: lastColumn } },
        { s: { r: 1, c: 0 }, e: { r: 1, c: lastColumn } }
    ];

    for (let rowNumber = 0; rowNumber < rows.length; rowNumber++) {
        for (let columnNumber = 0; columnNumber < columnCount; columnNumber++) {
            const address = XLSX.utils.encode_cell({ r: rowNumber, c: columnNumber });
            const cell = worksheet[address];
            if (!cell) continue;
            cell.s = typeof cell.v === 'number' ? moneyStyle : ordinaryStyle;
        }

        const firstCell = rows[rowNumber][0];
        if (firstCell === 'PEMASUKAN' || firstCell === 'PENGELUARAN') {
            merges.push({ s: { r: rowNumber, c: 0 }, e: { r: rowNumber, c: lastColumn } });
            for (let columnNumber = 0; columnNumber < columnCount; columnNumber++) {
                const cell = worksheet[XLSX.utils.encode_cell({ r: rowNumber, c: columnNumber })];
                if (cell) cell.s = { font: { bold: true, color: { rgb: '08765E' } }, fill: { patternType: 'solid', fgColor: { rgb: 'E8F7F1' } } };
            }
        }

        let rowStyle = null;
        if (rowNumber === 0) {
            rowStyle = { font: { name: 'Calibri', sz: 17, bold: true, color: { rgb: 'FFFFFF' } }, fill: { patternType: 'solid', fgColor: { rgb: '08765E' } }, alignment: { vertical: 'center' } };
        } else if (rowNumber === 1) {
            rowStyle = { font: { name: 'Calibri', sz: 10, italic: true, color: { rgb: '587184' } } };
        } else if (firstCell === 'Kategori') {
            rowStyle = { font: { bold: true, color: { rgb: 'FFFFFF' } }, fill: { patternType: 'solid', fgColor: { rgb: '123D50' } }, alignment: { horizontal: 'center', vertical: 'center' } };
        } else if (firstCell === 'Total Pemasukan') {
            rowStyle = { font: { bold: true, color: { rgb: '155C42' } }, fill: { patternType: 'solid', fgColor: { rgb: 'DDF3E4' } }, numFmt: moneyFormat };
        } else if (firstCell === 'Total Pengeluaran') {
            rowStyle = { font: { bold: true, color: { rgb: 'A64B36' } }, fill: { patternType: 'solid', fgColor: { rgb: 'FCE7DC' } }, numFmt: moneyFormat };
        } else if (firstCell === 'Net Income') {
            rowStyle = { font: { bold: true, sz: 12, color: { rgb: '075E50' } }, fill: { patternType: 'solid', fgColor: { rgb: 'CFF2E8' } }, numFmt: moneyFormat };
        }

        if (rowStyle) {
            for (let columnNumber = 0; columnNumber < columnCount; columnNumber++) {
                const cell = worksheet[XLSX.utils.encode_cell({ r: rowNumber, c: columnNumber })];
                if (cell) cell.s = rowStyle;
            }
        }
    }

    worksheet['!merges'] = merges;
    worksheet['!cols'] = Array.from({ length: columnCount }, function (unused, index) {
        return { wch: index === 0 ? 34 : 20 };
    });
    worksheet['!rows'] = [{ hpt: 32 }, { hpt: 22 }, { hpt: 8 }, { hpt: 26 }];
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Laporan Laba Rugi');
    XLSX.writeFile(workbook, 'laporan-laba-rugi-{{ $selectedMonth }}.xlsx');
});
</script>
@endpush

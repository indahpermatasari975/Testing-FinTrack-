<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $latestDate = Transaction::max('transaction_date');
        $endMonth = $request->validate(['bulan' => ['nullable', 'date_format:Y-m']])['bulan'] ?? ($latestDate ? date('Y-m', strtotime($latestDate)) : now()->format('Y-m'));
        $months = collect(range(2, 0))->map(fn (int $offset): string => date('Y-m', strtotime($endMonth.'-01 -'.$offset.' months')));
        $transactions = Transaction::with('account.category')
            ->whereBetween('transaction_date', [$months->first().'-01', date('Y-m-t', strtotime($endMonth.'-01'))])
            ->get();
        $categories = $transactions->pluck('account.category.name')->unique()->sort()->values();
        $rows = $categories->map(function (string $categoryName) use ($transactions, $months): array {
            $categoryTransactions = $transactions->where('account.category.name', $categoryName);
            $type = $categoryTransactions->first()->account->category->type;
            $amounts = [];

            foreach ($months as $month) {
                $monthTransactions = $categoryTransactions->filter(fn (Transaction $transaction): bool => $transaction->transaction_date->format('Y-m') === $month);
                $amounts[$month] = $type === 'income'
                    ? (float) $monthTransactions->sum('credit')
                    : (float) $monthTransactions->sum('debit');
            }

            return ['name' => $categoryName, 'type' => $type, 'months' => $amounts];
        });
        $totals = [];

        foreach ($months as $month) {
            $monthTransactions = $transactions->filter(fn (Transaction $transaction): bool => $transaction->transaction_date->format('Y-m') === $month);
            $income = (float) $monthTransactions->sum('credit');
            $expense = (float) $monthTransactions->sum('debit');
            $totals[$month] = ['income' => $income, 'expense' => $expense, 'net' => $income - $expense];
        }

        $exportRows = [
            ['LAPORAN LABA RUGI'],
            ['Ringkasan pemasukan dan pengeluaran selama tiga bulan'],
            [],
            array_merge(['Kategori'], $months->map(fn (string $month): string => date('M Y', strtotime($month.'-01')).' (Rp)')->all()),
            ['UANG MASUK'],
        ];

        foreach ($rows->where('type', 'income') as $row) {
            $exportRows[] = array_merge([$row['name']], array_values($row['months']));
        }

        $exportRows[] = array_merge(['Jumlah pemasukan'], $months->map(fn (string $month): float => $totals[$month]['income'])->all());
        $exportRows[] = [];
        $exportRows[] = ['UANG KELUAR'];

        foreach ($rows->where('type', 'expense') as $row) {
            $exportRows[] = array_merge([$row['name']], array_values($row['months']));
        }

        $exportRows[] = array_merge(['Jumlah pengeluaran'], $months->map(fn (string $month): float => $totals[$month]['expense'])->all());
        $exportRows[] = [];
        $exportRows[] = array_merge(['Sisa uang'], $months->map(fn (string $month): float => $totals[$month]['net'])->all());
        $exportRows[] = ['Laporan dibuat dari transaksi yang tersimpan di FinTrack.'];

        return view('reports.index', compact('months', 'rows', 'totals', 'endMonth', 'exportRows'));
    }
}

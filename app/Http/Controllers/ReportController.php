<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $latestDate = $user->transactions()->max('transaction_date');
        $selectedMonth = $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ])['bulan'] ?? ($latestDate ? date('Y-m', strtotime($latestDate)) : now('Asia/Jakarta')->format('Y-m'));
        $monthStart = $selectedMonth.'-01';
        $months = collect(range(2, 0))
            ->map(fn (int $offset): string => date('Y-m', strtotime($monthStart.' -'.$offset.' months')));

        $monthlyCategoryTotals = [];

        foreach ($months as $month) {
            $monthStartDate = $month.'-01';
            $monthEndDate = date('Y-m-t', strtotime($monthStartDate));

            $monthlyCategoryTotals[$month] = $user->transactions()
                ->join('accounts', 'transactions.account_id', '=', 'accounts.id')
                ->whereBetween('transactions.transaction_date', [$monthStartDate, $monthEndDate])
                ->select('accounts.category_id')
                ->selectRaw('SUM(transactions.credit) as income_amount')
                ->selectRaw('SUM(transactions.debit) as expense_amount')
                ->groupBy('accounts.category_id')
                ->get()
                ->keyBy('category_id');
        }

        $categories = $user->categories()->where('type', 'income')
            ->orderBy('name')
            ->get()
            ->concat($user->categories()->where('type', 'expense')->orderBy('name')->get());

        $rows = $categories->map(function (Category $category) use ($monthlyCategoryTotals, $months): array {
            $amounts = [];

            foreach ($months as $month) {
                $totals = $monthlyCategoryTotals[$month]->get($category->id);
                $amounts[$month] = $category->type === 'income'
                    ? (float) ($totals?->income_amount ?? 0)
                    : (float) ($totals?->expense_amount ?? 0);
            }

            return [
                'name' => $category->name,
                'type' => $category->type,
                'months' => $amounts,
            ];
        });

        $totals = [];

        foreach ($months as $month) {
            $totalIncome = (float) $rows->where('type', 'income')->sum(fn (array $row): float => $row['months'][$month]);
            $totalExpense = (float) $rows->where('type', 'expense')->sum(fn (array $row): float => $row['months'][$month]);
            $totals[$month] = [
                'income' => $totalIncome,
                'expense' => $totalExpense,
                'net' => $totalIncome - $totalExpense,
            ];
        }

        $exportRows = [
            ['LAPORAN LABA RUGI'],
            ['Laporan tiga bulan sampai '.date('F Y', strtotime($monthStart))],
            [],
            array_merge(['Kategori'], $months->map(fn (string $month): string => date('M Y', strtotime($month.'-01')).' (Rp)')->all()),
            ['PEMASUKAN'],
        ];

        foreach ($rows->where('type', 'income') as $row) {
            $exportRows[] = array_merge([$row['name']], array_values($row['months']));
        }

        $exportRows[] = array_merge(['Total Pemasukan'], $months->map(fn (string $month): float => $totals[$month]['income'])->all());
        $exportRows[] = [];
        $exportRows[] = ['PENGELUARAN'];

        foreach ($rows->where('type', 'expense') as $row) {
            $exportRows[] = array_merge([$row['name']], array_values($row['months']));
        }

        $exportRows[] = array_merge(['Total Pengeluaran'], $months->map(fn (string $month): float => $totals[$month]['expense'])->all());
        $exportRows[] = [];
        $exportRows[] = array_merge(['Net Income'], $months->map(fn (string $month): float => $totals[$month]['net'])->all());
        $columnCount = $months->count() + 1;

        return view('reports.index', compact('months', 'rows', 'totals', 'selectedMonth', 'exportRows', 'columnCount'));
    }
}

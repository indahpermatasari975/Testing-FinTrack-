<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $selectedMonth = $filters['month'] ?? now('Asia/Jakarta')->format('Y-m');
        $selectedDate = CarbonImmutable::createFromFormat('!Y-m-d', $selectedMonth.'-01');
        $monthStart = $selectedDate->toDateString();
        $monthEnd = $selectedDate->endOfMonth()->toDateString();
        $previousMonthDate = $selectedDate->subMonthNoOverflow();
        $previousMonthStart = $previousMonthDate->toDateString();
        $previousMonthEnd = $previousMonthDate->endOfMonth()->toDateString();
        $selectedChartYear = $selectedDate->year;

        $currentMonthTransactions = $user->transactions()
            ->whereBetween('transaction_date', [$monthStart, $monthEnd]);
        $previousMonthTransactions = $user->transactions()
            ->whereBetween('transaction_date', [$previousMonthStart, $previousMonthEnd]);

        $income = (float) (clone $currentMonthTransactions)->sum('credit');
        $expense = (float) (clone $currentMonthTransactions)->sum('debit');
        $previousIncome = (float) (clone $previousMonthTransactions)->sum('credit');
        $previousExpense = (float) (clone $previousMonthTransactions)->sum('debit');
        $net = $income - $expense;
        $previousNet = $previousIncome - $previousExpense;
        $incomeTrend = $income > $previousIncome ? 'Naik' : ($income < $previousIncome ? 'Turun' : 'Tidak berubah');
        $expenseTrend = $expense > $previousExpense ? 'Naik' : ($expense < $previousExpense ? 'Turun' : 'Tidak berubah');
        $netTrend = $net > $previousNet ? 'Naik' : ($net < $previousNet ? 'Turun' : 'Tidak berubah');

        $totalBudget = (float) $user->budgets()
            ->where('month', $selectedDate->month)
            ->where('year', $selectedDate->year)
            ->sum('amount');

        $chartStart = CarbonImmutable::create($selectedChartYear, 1, 1);
        $chartEnd = $chartStart->endOfYear();
        $monthlyTotals = $user->transactions()
            ->whereBetween('transaction_date', [$chartStart->toDateString(), $chartEnd->toDateString()])
            ->selectRaw('SUBSTR(transaction_date, 6, 2) as month_number, SUM(credit) as income, SUM(debit) as expense')
            ->groupByRaw('SUBSTR(transaction_date, 6, 2)')
            ->get()
            ->keyBy(fn (object $monthlyTotal): int => (int) $monthlyTotal->month_number);
        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartMonths = collect(range(1, 12))
            ->map(function (int $month) use ($monthlyTotals, $monthLabels): array {
                $monthlyTotal = $monthlyTotals->get($month);

                return [
                    'label' => $monthLabels[$month - 1],
                    'income' => (float) ($monthlyTotal?->income ?? 0),
                    'expense' => (float) ($monthlyTotal?->expense ?? 0),
                ];
            })
            ->all();

        $transactions = $user->transactions()
            ->with('account')
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        $calendarTransactionCounts = $user->transactions()
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->select('transaction_date')
            ->selectRaw('COUNT(*) as transaction_count')
            ->groupBy('transaction_date')
            ->get()
            ->mapWithKeys(fn (object $dailyTotal): array => [
                (int) CarbonImmutable::parse($dailyTotal->transaction_date)->day => (int) $dailyTotal->transaction_count,
            ]);
        $calendarCells = array_merge(
            array_fill(0, $selectedDate->dayOfWeek, null),
            range(1, $selectedDate->daysInMonth),
        );
        $calendarCells = array_pad($calendarCells, (int) (ceil(count($calendarCells) / 7) * 7), null);
        $calendarMonthLabels = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return view('dashboard', [
            'selectedMonth' => $selectedMonth,
            'selectedChartYear' => $selectedChartYear,
            'income' => $income,
            'expense' => $expense,
            'net' => $net,
            'totalBudget' => $totalBudget,
            'previousIncome' => $previousIncome,
            'previousExpense' => $previousExpense,
            'netChange' => $net - $previousNet,
            'incomeTrend' => $incomeTrend,
            'expenseTrend' => $expenseTrend,
            'netTrend' => $netTrend,
            'chartMonths' => $chartMonths,
            'calendarMonthLabel' => $calendarMonthLabels[$selectedDate->month].' '.$selectedDate->year,
            'calendarCells' => $calendarCells,
            'calendarTransactionCounts' => $calendarTransactionCounts,
            'previousCalendarMonth' => $previousMonthDate->format('Y-m'),
            'nextCalendarMonth' => $selectedDate->addMonthNoOverflow()->format('Y-m'),
            'today' => now('Asia/Jakarta')->toDateString(),
            'transactions' => $transactions,
        ]);
    }
}

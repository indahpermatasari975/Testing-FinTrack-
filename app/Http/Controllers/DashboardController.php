<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $monthly = Transaction::query()
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as month, SUM(credit) as income, SUM(debit) as expense")
            ->groupBy('month')->orderByDesc('month')->limit(6)->get()->sortBy('month')->values();
        $selectedMonth = $monthly->last()?->month ?? now()->format('Y-m');
        $current = $monthly->firstWhere('month', $selectedMonth);
        $selectedDate = now()->setDate((int) substr($selectedMonth, 0, 4), (int) substr($selectedMonth, 5, 2), 1);
        $totalBudget = Budget::where('month', $selectedDate->month)->where('year', $selectedDate->year)->sum('amount');

        return view('dashboard', [
            'income' => (float) ($current?->income ?? 0),
            'expense' => (float) ($current?->expense ?? 0),
            'net' => (float) ($current?->income ?? 0) - (float) ($current?->expense ?? 0),
            'totalBudget' => (float) $totalBudget,
            'months' => $monthly,
            'transactions' => Transaction::with('account')
                ->whereBetween('transaction_date', [$selectedMonth.'-01', date('Y-m-t', strtotime($selectedMonth.'-01'))])
                ->orderBy('transaction_date')->orderBy('id')->take(5)->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\FinancialNotification;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $namaBulan = [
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

        $namaBulanSingkat = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        // Kumpulkan semua bulan yang memiliki anggaran atau transaksi, ditambah bulan sekarang
        $budgetPeriods = $user->budgets()->select('year', 'month')
            ->distinct()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get()
            ->map(fn (Budget $item): string => sprintf('%04d-%02d', $item->year, $item->month));

        $transactionPeriods = $user->transactions()->select('transaction_date')
            ->distinct()
            ->get()
            ->map(fn (Transaction $item): string => $item->transaction_date->format('Y-m'))
            ->unique();

        $currentPeriod = now('Asia/Jakarta')->format('Y-m');
        $allPeriods = collect([$currentPeriod])
            ->merge($budgetPeriods)
            ->merge($transactionPeriods)
            ->unique()
            ->sortDesc()
            ->values();

        // Gunakan periode dari query ?periode=YYYY-MM, atau bulan terbaru yang sudah punya anggaran
        $defaultPeriod = $budgetPeriods->first() ?? $currentPeriod;
        $selectedPeriod = $request->input('periode', $defaultPeriod);

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $selectedPeriod)) {
            $selectedPeriod = $defaultPeriod;
        }

        if (! $allPeriods->contains($selectedPeriod)) {
            $allPeriods = $allPeriods->push($selectedPeriod)->sortDesc()->values();
        }

        [$selectedYear, $selectedMonth] = array_map('intval', explode('-', $selectedPeriod));

        // Ambil anggaran dan total pengeluaran kategori pada bulan terpilih
        $budgets = $user->budgets()->with('category')
            ->where('year', $selectedYear)
            ->where('month', $selectedMonth)
            ->orderByDesc('amount')
            ->get();

        $startDate = sprintf('%04d-%02d-01', $selectedYear, $selectedMonth);
        $endDate = date('Y-m-t', strtotime($startDate));

        $usedByCategory = Transaction::query()
            ->where('transactions.user_id', $user->id)
            ->join('accounts', 'accounts.id', '=', 'transactions.account_id')
            ->join('categories', 'categories.id', '=', 'accounts.category_id')
            ->where('categories.type', 'expense')
            ->whereBetween('transactions.transaction_date', [$startDate, $endDate])
            ->selectRaw('accounts.category_id, SUM(transactions.debit) as total_used')
            ->groupBy('accounts.category_id')
            ->pluck('total_used', 'accounts.category_id');

        $budgetRows = [];
        $totalBudget = 0.0;
        $totalUsed = 0.0;

        foreach ($budgets as $budget) {
            $budgetAmount = (float) $budget->amount;
            $usedAmount = max(0.0, (float) ($usedByCategory[$budget->category_id] ?? 0));
            $remainingAmount = $budgetAmount - $usedAmount;
            $percent = $budgetAmount > 0 ? ($usedAmount / $budgetAmount) * 100 : 0.0;

            if ($percent >= 85) {
                $barColor = '#ef4444';
            } elseif ($percent >= 65) {
                $barColor = '#3b82f6';
            } else {
                $barColor = '#10b981';
            }

            $budgetRows[] = [
                'budget' => $budget,
                'category_name' => $budget->category->name,
                'icon' => FinancialNotification::categoryIcon($budget->category->name),
                'budget_amount' => $budgetAmount,
                'used_amount' => $usedAmount,
                'remaining_amount' => $remainingAmount,
                'percent' => $percent,
                'bar_width' => min(100, $percent),
                'bar_color' => $barColor,
            ];

            $totalBudget += $budgetAmount;
            $totalUsed += $usedAmount;
        }

        $remainingBudget = $totalBudget - $totalUsed;
        $usedPercent = $totalBudget > 0 ? ($totalUsed / $totalBudget) * 100 : 0.0;

        // Cek kategori yang mendekati atau melewati batas anggaran (>= 80%)
        $budgetAlerts = collect($budgetRows)
            ->filter(fn (array $row): bool => $row['percent'] >= 80)
            ->sortByDesc('percent')
            ->values();

        $unreadNotificationsCount = $request->user()
            ?->financialNotifications()
            ->where('is_read', false)
            ->count() ?? 0;

        $latestNotification = $request->user()
            ?->financialNotifications()
            ->latest('created_at')
            ->first();

        // Siapkan data grafik Pengeluaran vs Anggaran (maksimal 4 bulan terakhir hingga periode dipilih)
        $chartPeriods = $allPeriods
            ->filter(fn (string $period): bool => $period <= $selectedPeriod)
            ->take(4)
            ->reverse()
            ->values();

        $chartData = [];
        $chartMax = 3000000.0;

        foreach ($chartPeriods as $period) {
            [$year, $month] = array_map('intval', explode('-', $period));
            $monthStart = sprintf('%04d-%02d-01', $year, $month);
            $monthEnd = date('Y-m-t', strtotime($monthStart));

            $monthBudget = (float) $user->budgets()->where('year', $year)
                ->where('month', $month)
                ->sum('amount');

            $monthExpense = (float) $user->transactions()
                ->join('accounts', 'accounts.id', '=', 'transactions.account_id')
                ->join('categories', 'categories.id', '=', 'accounts.category_id')
                ->where('categories.type', 'expense')
                ->whereBetween('transactions.transaction_date', [$monthStart, $monthEnd])
                ->sum('transactions.debit');

            $chartMax = max($chartMax, $monthBudget, $monthExpense);

            $chartData[] = [
                'label' => $namaBulanSingkat[$month],
                'budget' => $monthBudget,
                'expense' => $monthExpense,
            ];
        }

        // Ambil 3 aktivitas anggaran terakhir
        $recentActivities = $user->budgets()->with('category')
            ->latest('updated_at')
            ->take(3)
            ->get();

        $categories = $user->categories()->where('type', 'expense')
            ->orderBy('name')
            ->get();

        return view('budgets.index', compact(
            'selectedPeriod',
            'selectedMonth',
            'selectedYear',
            'budgetRows',
            'totalBudget',
            'totalUsed',
            'remainingBudget',
            'usedPercent',
            'budgetAlerts',
            'unreadNotificationsCount',
            'latestNotification',
            'chartData',
            'chartMax',
            'recentActivities',
            'categories',
            'namaBulan',
        ));
    }

    public function create(Request $request): View
    {
        return view('budgets.form', [
            'budget' => new Budget(['month' => now()->month, 'year' => now()->year]),
            'categories' => $request->user()->categories()->where('type', 'expense')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $budget = $request->user()->budgets()->create($this->validatedData($request));

        return redirect()
            ->route('anggaran.index', ['periode' => sprintf('%04d-%02d', $budget->year, $budget->month)])
            ->with('success', 'Anggaran berhasil ditambahkan.');
    }

    public function edit(Request $request, Budget $budget): View
    {
        $budget = $request->user()->budgets()->findOrFail($budget->id);

        return view('budgets.form', [
            'budget' => $budget,
            'categories' => $request->user()->categories()->where('type', 'expense')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Budget $budget): RedirectResponse
    {
        $budget = $request->user()->budgets()->findOrFail($budget->id);
        $budget->update($this->validatedData($request, $budget));

        return redirect()
            ->route('anggaran.index', ['periode' => sprintf('%04d-%02d', $budget->year, $budget->month)])
            ->with('success', 'Anggaran berhasil diperbarui.');
    }

    public function destroy(Request $request, Budget $budget): RedirectResponse
    {
        $budget = $request->user()->budgets()->findOrFail($budget->id);
        $periode = sprintf('%04d-%02d', $budget->year, $budget->month);
        $budget->delete();

        return redirect()
            ->route('anggaran.index', ['periode' => $periode])
            ->with('success', 'Anggaran berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Budget $budget = null): array
    {
        return $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query
                    ->where('user_id', $request->user()->id)
                    ->where('type', 'expense')),
                Rule::unique('budgets')->where(fn ($query) => $query
                    ->where('user_id', $request->user()->id)
                    ->where('month', $request->integer('month'))
                    ->where('year', $request->integer('year')))->ignore($budget),
            ],
        ]);
    }
}

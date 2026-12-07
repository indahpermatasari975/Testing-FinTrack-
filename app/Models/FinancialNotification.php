<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class FinancialNotification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'total_expense',
        'transaction_count',
        'category_details',
        'summary_date',
        'is_read',
        'fingerprint',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'total_expense' => 'decimal:2',
        'transaction_count' => 'integer',
        'category_details' => 'array',
        'summary_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Build the daily expense summary grouped by expense category for a date.
     *
     * @return array{
     *     categories: Collection<int, array{category_id: int, name: string, amount: float, transaction_count: int, icon: string}>,
     *     category_details: list<array{category_id: int, name: string, amount: float, transaction_count: int}>,
     *     total_expense: float,
     *     transaction_count: int,
     *     largest_category: array{category_id: int, name: string, amount: float, transaction_count: int, icon: string}|null,
     *     message: string
     * }
     */
    public static function dailyExpenseSummary(string $date, User $user): array
    {
        $categories = Transaction::query()
            ->where('transactions.user_id', $user->id)
            ->join('accounts', 'accounts.id', '=', 'transactions.account_id')
            ->join('categories', 'categories.id', '=', 'accounts.category_id')
            ->where('categories.type', 'expense')
            ->whereDate('transactions.transaction_date', $date)
            ->selectRaw('categories.id AS category_id, categories.name, SUM(transactions.debit) AS amount, COUNT(transactions.id) AS transaction_count')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('amount')
            ->get()
            ->map(fn (Transaction $row): array => [
                'category_id' => (int) $row->category_id,
                'name' => $row->name,
                'amount' => (float) $row->amount,
                'transaction_count' => (int) $row->transaction_count,
                'icon' => static::categoryIcon($row->name),
            ]);

        $categoryDetails = $categories
            ->map(fn (array $category): array => [
                'category_id' => $category['category_id'],
                'name' => $category['name'],
                'amount' => $category['amount'],
                'transaction_count' => $category['transaction_count'],
            ])
            ->values()
            ->all();

        $totalExpense = (float) $categories->sum('amount');
        $transactionCount = (int) $categories->sum('transaction_count');
        $largestCategory = $categories->first();
        $message = $transactionCount === 0
            ? 'Hari ini belum ada pengeluaran. Catat transaksi saat kamu mulai berbelanja.'
            : sprintf(
                'Pengeluaran hari ini Rp%s dari %d transaksi. Kategori terbesar: %s.',
                number_format($totalExpense, 0, ',', '.'),
                $transactionCount,
                $largestCategory['name'],
            );

        return [
            'categories' => $categories,
            'category_details' => $categoryDetails,
            'total_expense' => $totalExpense,
            'transaction_count' => $transactionCount,
            'largest_category' => $largestCategory,
            'message' => $message,
        ];
    }

    /**
     * Resolve the Bootstrap icon class for an expense category name.
     */
    public static function categoryIcon(string $categoryName): string
    {
        $name = mb_strtolower($categoryName);

        return match (true) {
            str_contains($name, 'transport') => 'bi-car-front-fill',
            str_contains($name, 'meal') => 'bi-cup-hot-fill',
            str_contains($name, 'family') => 'bi-house-heart-fill',
            default => 'bi-receipt-cutoff',
        };
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->assertAccountOwnersAreConsistent();
        $this->assertTransactionOwnersAreConsistent();
        $this->assertBudgetOwnersAreConsistent();

        if (! Schema::hasColumn('transactions', 'user_id')) {
            Schema::table('transactions', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable();
            });
        }

        DB::table('transactions')
            ->whereNull('user_id')
            ->update([
                'user_id' => DB::raw(
                    '(SELECT accounts.user_id FROM accounts WHERE accounts.id = transactions.account_id)'
                ),
            ]);

        if (DB::table('transactions')->whereNull('user_id')->exists()) {
            throw new RuntimeException(
                'Some transactions could not inherit an owner from their account.'
            );
        }

        if (! Schema::hasColumn('budgets', 'user_id')) {
            Schema::table('budgets', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable();
            });
        }

        DB::table('budgets')
            ->whereNull('user_id')
            ->update([
                'user_id' => DB::raw(
                    '(SELECT categories.user_id FROM categories WHERE categories.id = budgets.category_id)'
                ),
            ]);

        if (DB::table('budgets')->whereNull('user_id')->exists()) {
            throw new RuntimeException(
                'Some budgets could not inherit an owner from their category.'
            );
        }

        Schema::table('transactions', function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
        });

        Schema::table('budgets', function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
        });

        $this->rebuildDailyNotificationSummaries();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('transactions')->exists() || DB::table('budgets')->exists()) {
            throw new RuntimeException(
                'Ownership columns cannot be removed while transactions or budgets contain data.'
            );
        }

        Schema::table('transactions', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('budgets', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }

    private function assertAccountOwnersAreConsistent(): void
    {
        $hasUnownedAccounts = DB::table('accounts')
            ->leftJoin('users', 'users.id', '=', 'accounts.user_id')
            ->leftJoin('categories', 'categories.id', '=', 'accounts.category_id')
            ->whereNull('users.id')
            ->orWhereNull('categories.user_id')
            ->orWhereColumn('accounts.user_id', '!=', 'categories.user_id')
            ->exists();

        if ($hasUnownedAccounts) {
            throw new RuntimeException(
                'Account ownership does not match its category. Resolve the ownership before migrating.'
            );
        }
    }

    private function assertTransactionOwnersAreConsistent(): void
    {
        $query = DB::table('transactions')
            ->leftJoin('accounts', 'accounts.id', '=', 'transactions.account_id')
            ->whereNull('accounts.user_id');

        if (Schema::hasColumn('transactions', 'user_id')) {
            $query->orWhereNull('transactions.user_id')
                ->orWhereColumn('transactions.user_id', '!=', 'accounts.user_id');
        }

        if ($query->exists()) {
            throw new RuntimeException(
                'Transaction ownership cannot be inferred consistently from its account.'
            );
        }
    }

    private function assertBudgetOwnersAreConsistent(): void
    {
        $query = DB::table('budgets')
            ->leftJoin('categories', 'categories.id', '=', 'budgets.category_id')
            ->whereNull('categories.user_id');

        if (Schema::hasColumn('budgets', 'user_id')) {
            $query->orWhereNull('budgets.user_id')
                ->orWhereColumn('budgets.user_id', '!=', 'categories.user_id');
        }

        if ($query->exists()) {
            throw new RuntimeException(
                'Budget ownership cannot be inferred consistently from its category.'
            );
        }
    }

    private function rebuildDailyNotificationSummaries(): void
    {
        $notifications = DB::table('notifications')
            ->where('type', 'daily_expense')
            ->whereNotNull('summary_date')
            ->get(['id', 'user_id', 'summary_date']);

        foreach ($notifications as $notification) {
            $categoryTotals = DB::table('transactions')
                ->join('accounts', 'accounts.id', '=', 'transactions.account_id')
                ->join('categories', 'categories.id', '=', 'accounts.category_id')
                ->where('transactions.user_id', $notification->user_id)
                ->whereDate('transactions.transaction_date', $notification->summary_date)
                ->where('categories.type', 'expense')
                ->selectRaw(
                    'categories.id AS category_id, categories.name, SUM(transactions.debit) AS amount, COUNT(transactions.id) AS transaction_count'
                )
                ->groupBy('categories.id', 'categories.name')
                ->orderByDesc('amount')
                ->get();

            $categoryDetails = $categoryTotals
                ->map(fn (object $category): array => [
                    'category_id' => (int) $category->category_id,
                    'name' => $category->name,
                    'amount' => (float) $category->amount,
                    'transaction_count' => (int) $category->transaction_count,
                ])
                ->all();

            $totalExpense = (float) $categoryTotals->sum('amount');
            $transactionCount = (int) $categoryTotals->sum('transaction_count');
            $message = $transactionCount === 0
                ? 'Hari ini belum ada pengeluaran. Catat transaksi saat kamu mulai berbelanja.'
                : sprintf(
                    'Pengeluaran hari ini Rp%s dari %d transaksi. Kategori terbesar: %s.',
                    number_format($totalExpense, 0, ',', '.'),
                    $transactionCount,
                    $categoryTotals->first()->name,
                );

            DB::table('notifications')
                ->where('id', $notification->id)
                ->update([
                    'message' => $message,
                    'total_expense' => $totalExpense,
                    'transaction_count' => $transactionCount,
                    'category_details' => json_encode($categoryDetails, JSON_THROW_ON_ERROR),
                ]);
        }
    }
};

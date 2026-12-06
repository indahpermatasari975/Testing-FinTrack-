<?php

use App\Models\FinancialNotification;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('notifications:daily-expense-summary', function (): void {
    $summaryDate = now('Asia/Jakarta')->toDateString();
    $summary = FinancialNotification::dailyExpenseSummary($summaryDate);
    $encodedDetails = json_encode($summary['category_details'], JSON_THROW_ON_ERROR);
    $usersProcessed = 0;

    User::query()->select('id')->chunkById(100, function ($users) use ($summaryDate, $summary, $encodedDetails, &$usersProcessed): void {
        $rows = $users->map(fn (User $user): array => [
            'user_id' => $user->id,
            'title' => 'Ringkasan pengeluaran harian',
            'message' => $summary['message'],
            'type' => 'daily_expense',
            'total_expense' => $summary['total_expense'],
            'transaction_count' => $summary['transaction_count'],
            'category_details' => $encodedDetails,
            'summary_date' => $summaryDate,
            'fingerprint' => 'daily-expense-'.$summaryDate,
        ])->all();

        FinancialNotification::upsert(
            $rows,
            ['user_id', 'type', 'summary_date'],
            ['title', 'message', 'total_expense', 'transaction_count', 'category_details', 'fingerprint'],
        );

        $usersProcessed += count($rows);
    });

    $this->info("Ringkasan {$summaryDate} diproses untuk {$usersProcessed} pengguna.");
})->purpose('Buat ringkasan pengeluaran harian untuk semua pengguna');

Schedule::command('notifications:daily-expense-summary')
    ->dailyAt('20:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

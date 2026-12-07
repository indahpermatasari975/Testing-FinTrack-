<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Add the example user, categories, accounts, and transactions.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password')],
        );

        $categories = [
            'Salary' => 'income',
            'Other Income' => 'income',
            'Family Expense' => 'expense',
            'Transport Expense' => 'expense',
            'Meal Expense' => 'expense',
        ];

        foreach ($categories as $name => $type) {
            $user->categories()->updateOrCreate(['name' => $name], ['type' => $type]);
        }

        $accounts = [
            ['401', 'Gaji Karyawan', 'Salary'],
            ['402', 'Gaji Ketua MPR', 'Salary'],
            ['403', 'Profit Trading', 'Other Income'],
            ['601', 'Biaya Sekolah', 'Family Expense'],
            ['602', 'Bensin', 'Transport Expense'],
            ['603', 'Parkir', 'Transport Expense'],
            ['604', 'Makan Siang', 'Meal Expense'],
            ['605', 'Makanan Pokok Bulanan', 'Meal Expense'],
        ];

        foreach ($accounts as [$code, $name, $categoryName]) {
            $category = $user->categories()->where('name', $categoryName)->firstOrFail();

            $user->accounts()->updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'category_id' => $category->id],
            );
        }

        $transactions = [
            ['2022-01-01', '401', 'Gaji Di Perusahaan A', 0, 5000000],
            ['2022-01-01', '402', 'Gaji Ketua', 0, 7000000],
            ['2022-01-10', '602', 'Bensin Anak', 25000, 0],
            ['2022-01-15', '603', 'Parkir', 15000, 0],
            ['2022-01-20', '604', 'Makan Siang', 3000, 0],
            ['2022-01-22', '602', 'Bensin Perjalanan', 160000, 0],
            ['2022-01-23', '605', 'Makanan Bulanan', 147000, 0],
            ['2022-01-25', '601', 'Biaya Sekolah', 500000, 0],
            ['2022-01-31', '403', 'Pendapatan Trading Januari', 0, 5500000],

            ['2022-02-01', '401', 'Gaji Bulan Februari', 0, 12000000],
            ['2022-02-02', '403', 'Pendapatan Trading Februari', 0, 6000000],
            ['2022-02-05', '601', 'Biaya Sekolah Februari', 3500000, 0],
            ['2022-02-10', '602', 'Bensin Februari', 235000, 0],
            ['2022-02-15', '603', 'Parkir Februari', 15000, 0],
            ['2022-02-20', '604', 'Makan Siang Februari', 100000, 0],
            ['2022-02-21', '605', 'Makanan Bulanan Februari', 200000, 0],

            ['2022-03-01', '401', 'Gaji Bulan Maret', 0, 12000000],
            ['2022-03-02', '403', 'Pendapatan Trading Maret', 0, 3500000],
            ['2022-03-05', '601', 'Biaya Sekolah Maret', 4500000, 0],
            ['2022-03-10', '602', 'Bensin Maret', 210000, 0],
            ['2022-03-15', '603', 'Parkir Maret', 15000, 0],
            ['2022-03-20', '604', 'Makan Siang Maret', 75000, 0],
            ['2022-03-21', '605', 'Makanan Bulanan Maret', 100000, 0],
        ];

        foreach ($transactions as [$date, $accountCode, $description, $debit, $credit]) {
            $account = $user->accounts()->where('code', $accountCode)->firstOrFail();

            $user->transactions()->firstOrCreate(
                [
                    'account_id' => $account->id,
                    'transaction_date' => $date,
                    'description' => $description,
                ],
                ['debit' => $debit, 'credit' => $credit],
            );
        }
    }
}

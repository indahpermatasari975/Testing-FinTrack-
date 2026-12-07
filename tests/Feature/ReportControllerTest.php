<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_profit_loss_report_and_export_rows_cover_three_months_ending_with_selected_month(): void
    {
        $user = User::factory()->create();
        $salaryCategory = $user->categories()->create(['name' => 'Salary', 'type' => 'income']);
        $otherIncomeCategory = $user->categories()->create(['name' => 'Other Income', 'type' => 'income']);
        $mealCategory = $user->categories()->create(['name' => 'Meal Expense', 'type' => 'expense']);
        $salaryAccount = $user->accounts()->create(['code' => '401', 'name' => 'Monthly Salary', 'category_id' => $salaryCategory->id]);
        $otherIncomeAccount = $user->accounts()->create(['code' => '402', 'name' => 'Side Income', 'category_id' => $otherIncomeCategory->id]);
        $mealAccount = $user->accounts()->create(['code' => '601', 'name' => 'Lunch', 'category_id' => $mealCategory->id]);

        $user->transactions()->create(['transaction_date' => '2022-01-10', 'account_id' => $salaryAccount->id, 'description' => 'January salary', 'debit' => 0, 'credit' => 1000000]);
        $user->transactions()->create(['transaction_date' => '2022-01-15', 'account_id' => $otherIncomeAccount->id, 'description' => 'January side income', 'debit' => 0, 'credit' => 500000]);
        $user->transactions()->create(['transaction_date' => '2022-01-20', 'account_id' => $mealAccount->id, 'description' => 'January lunch', 'debit' => 250000, 'credit' => 0]);
        $user->transactions()->create(['transaction_date' => '2021-12-20', 'account_id' => $salaryAccount->id, 'description' => 'December salary', 'debit' => 0, 'credit' => 700000]);
        $user->transactions()->create(['transaction_date' => '2022-02-10', 'account_id' => $salaryAccount->id, 'description' => 'February salary', 'debit' => 0, 'credit' => 2000000]);

        $otherUser = User::factory()->create();
        $otherCategory = $otherUser->categories()->create(['name' => 'Private income', 'type' => 'income']);
        $otherAccount = $otherUser->accounts()->create(['code' => '401', 'name' => 'Private salary', 'category_id' => $otherCategory->id]);
        $otherUser->transactions()->create([
            'transaction_date' => '2022-01-10',
            'account_id' => $otherAccount->id,
            'description' => 'Private January salary',
            'debit' => 0,
            'credit' => 50000000,
        ]);

        $response = $this->actingAs($user)
            ->get(route('laporan.index', ['bulan' => '2022-01']));

        $response->assertOk()
            ->assertViewHas('selectedMonth', '2022-01')
            ->assertViewHas('months', function ($months): bool {
                return $months->all() === ['2021-11', '2021-12', '2022-01'];
            })
            ->assertViewHas('totals', [
                '2021-11' => ['income' => 0.0, 'expense' => 0.0, 'net' => 0.0],
                '2021-12' => ['income' => 700000.0, 'expense' => 0.0, 'net' => 700000.0],
                '2022-01' => ['income' => 1500000.0, 'expense' => 250000.0, 'net' => 1250000.0],
            ])
            ->assertSee('Salary')
            ->assertSee('Nov 2021')
            ->assertSee('Dec 2021')
            ->assertSee('Jan 2022')
            ->assertSee('laporan-laba-rugi-2022-01.xlsx')
            ->assertViewHas('exportRows', function (array $rows): bool {
                return $rows[3] === ['Kategori', 'Nov 2021 (Rp)', 'Dec 2021 (Rp)', 'Jan 2022 (Rp)']
                    && in_array(['Total Pemasukan', 0.0, 700000.0, 1500000.0], $rows, true)
                    && in_array(['Total Pengeluaran', 0.0, 0.0, 250000.0], $rows, true)
                    && in_array(['Net Income', 0.0, 700000.0, 1250000.0], $rows, true);
            });
    }
}

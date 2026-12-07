<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_database_totals_for_the_selected_month(): void
    {
        $user = User::factory()->create();
        $incomeCategory = $user->categories()->create(['name' => 'Salary', 'type' => 'income']);
        $expenseCategory = $user->categories()->create(['name' => 'Meal Expense', 'type' => 'expense']);
        $incomeAccount = $user->accounts()->create(['code' => '401', 'name' => 'Monthly Salary', 'category_id' => $incomeCategory->id]);
        $expenseAccount = $user->accounts()->create(['code' => '601', 'name' => 'Lunch', 'category_id' => $expenseCategory->id]);

        $user->transactions()->create(['transaction_date' => '2022-01-10', 'account_id' => $incomeAccount->id, 'description' => 'January salary', 'debit' => 0, 'credit' => 1000000]);
        $user->transactions()->create(['transaction_date' => '2022-01-11', 'account_id' => $expenseAccount->id, 'description' => 'January lunch', 'debit' => 200000, 'credit' => 0]);
        $user->transactions()->create(['transaction_date' => '2022-02-10', 'account_id' => $incomeAccount->id, 'description' => 'February salary', 'debit' => 0, 'credit' => 1500000]);
        $user->transactions()->create(['transaction_date' => '2022-02-11', 'account_id' => $expenseAccount->id, 'description' => 'February lunch', 'debit' => 250000, 'credit' => 0]);
        $user->budgets()->create(['category_id' => $expenseCategory->id, 'month' => 2, 'year' => 2022, 'amount' => 500000]);

        $otherUser = User::factory()->create();
        $otherCategory = $otherUser->categories()->create(['name' => 'Other Salary', 'type' => 'income']);
        $otherAccount = $otherUser->accounts()->create(['code' => '401', 'name' => 'Other Salary', 'category_id' => $otherCategory->id]);
        $otherUser->transactions()->create([
            'transaction_date' => '2022-02-10',
            'account_id' => $otherAccount->id,
            'description' => 'Private salary',
            'debit' => 0,
            'credit' => 99999999,
        ]);

        $response = $this->actingAs($user)
            ->get(route('dashboard', ['month' => '2022-02']));

        $response->assertOk()
            ->assertViewHas('income', 1500000.0)
            ->assertViewHas('expense', 250000.0)
            ->assertViewHas('net', 1250000.0)
            ->assertViewHas('totalBudget', 500000.0)
            ->assertViewHas('previousIncome', 1000000.0)
            ->assertViewHas('previousExpense', 200000.0)
            ->assertViewHas('netChange', 450000.0)
            ->assertViewHas('selectedChartYear', 2022)
            ->assertViewHas('chartMonths', function (array $chartMonths): bool {
                return count($chartMonths) === 12
                    && $chartMonths[0] === ['label' => 'Jan', 'income' => 1000000.0, 'expense' => 200000.0]
                    && $chartMonths[1] === ['label' => 'Feb', 'income' => 1500000.0, 'expense' => 250000.0]
                    && $chartMonths[11] === ['label' => 'Des', 'income' => 0.0, 'expense' => 0.0];
            })
            ->assertViewHas('calendarTransactionCounts', function ($transactionCounts): bool {
                return $transactionCounts->get(10) === 1
                    && $transactionCounts->get(11) === 1;
            })
            ->assertSee('value="2022-02"', false)
            ->assertSee('Tahun grafik')
            ->assertSee('>2022</strong>', false)
            ->assertSee('Kalender transaksi')
            ->assertSee('Bulan berikutnya')
            ->assertSee('February salary');
    }

    public function test_new_user_sees_empty_financial_totals(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('income', 0.0)
            ->assertViewHas('expense', 0.0)
            ->assertViewHas('net', 0.0)
            ->assertViewHas('totalBudget', 0.0)
            ->assertViewHas('transactions', fn ($transactions): bool => $transactions->isEmpty());
    }
}

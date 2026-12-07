<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_filters_and_summary_use_the_same_results(): void
    {
        $user = User::factory()->create();
        $incomeCategory = Category::create(['name' => 'Salary', 'type' => 'income']);
        $expenseCategory = Category::create(['name' => 'Meal Expense', 'type' => 'expense']);
        $incomeAccount = Account::create(['code' => '401', 'name' => 'Monthly Salary', 'category_id' => $incomeCategory->id]);
        $expenseAccount = Account::create(['code' => '601', 'name' => 'Lunch', 'category_id' => $expenseCategory->id]);

        Transaction::create(['transaction_date' => '2022-01-10', 'account_id' => $incomeAccount->id, 'description' => 'Salary credit', 'debit' => 0, 'credit' => 1000000]);
        Transaction::create(['transaction_date' => '2022-01-11', 'account_id' => $incomeAccount->id, 'description' => 'Project payment', 'debit' => 0, 'credit' => 250000]);
        Transaction::create(['transaction_date' => '2022-01-12', 'account_id' => $expenseAccount->id, 'description' => 'Lunch payment', 'debit' => 50000, 'credit' => 0]);
        Transaction::create(['transaction_date' => '2022-02-10', 'account_id' => $incomeAccount->id, 'description' => 'February salary', 'debit' => 0, 'credit' => 2000000]);

        $response = $this->actingAs($user)
            ->get(route('transaksi.index', [
                'start_date' => '2022-01-01',
                'end_date' => '2022-01-31',
                'account_id' => $incomeAccount->id,
                'type' => 'income',
                'search' => '401',
            ]));

        $response->assertOk()
            ->assertViewHas('totalIncome', 1250000.0)
            ->assertViewHas('totalExpense', 0.0)
            ->assertViewHas('transactionCount', 2)
            ->assertSee('Salary credit')
            ->assertSee('Project payment')
            ->assertSee('Export Excel')
            ->assertDontSee('Lunch payment')
            ->assertDontSee('February salary');

        $this->actingAs($user)
            ->get(route('transaksi.index', ['search' => 'Project payment']))
            ->assertOk()
            ->assertSee('Project payment')
            ->assertDontSee('Salary credit');

        $this->actingAs($user)
            ->get(route('transaksi.index', ['search' => 'Monthly Salary']))
            ->assertOk()
            ->assertSee('Salary credit')
            ->assertSee('Project payment');
    }

    public function test_transaction_form_shows_account_category_for_budget_matching(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Meal Expense', 'type' => 'expense']);
        Account::create(['code' => '604', 'name' => 'Lunch', 'category_id' => $category->id]);

        $response = $this->actingAs($user)->get(route('transaksi.create'));

        $response->assertOk()
            ->assertSee('604 · Lunch (Meal Expense · Pengeluaran)');
    }

    public function test_excel_export_uses_active_filters_and_keeps_debit_and_credit_columns_separate(): void
    {
        $user = User::factory()->create();
        $incomeCategory = Category::create(['name' => 'Salary', 'type' => 'income']);
        $expenseCategory = Category::create(['name' => 'Meal Expense', 'type' => 'expense']);
        $incomeAccount = Account::create(['code' => '401', 'name' => 'Monthly Salary', 'category_id' => $incomeCategory->id]);
        $expenseAccount = Account::create(['code' => '601', 'name' => 'Lunch', 'category_id' => $expenseCategory->id]);

        Transaction::create([
            'transaction_date' => '2022-01-15',
            'account_id' => $incomeAccount->id,
            'description' => 'Salary payment',
            'debit' => 0,
            'credit' => 1250.75,
        ]);
        Transaction::create([
            'transaction_date' => '2022-01-16',
            'account_id' => $expenseAccount->id,
            'description' => 'Lunch payment',
            'debit' => 50.25,
            'credit' => 0,
        ]);
        Transaction::create([
            'transaction_date' => '2022-02-15',
            'account_id' => $incomeAccount->id,
            'description' => 'February salary payment',
            'debit' => 0,
            'credit' => 2000,
        ]);

        $response = $this->actingAs($user)
            ->get(route('transaksi.export', [
                'start_date' => '2022-01-01',
                'end_date' => '2022-01-31',
                'search' => 'payment',
            ]));

        $response->assertOk()
            ->assertJsonCount(2, 'transactions')
            ->assertJsonPath('total_income', 1250.75)
            ->assertJsonPath('total_expense', 50.25);

        $this->assertSame([
            'date' => '2022-01-15',
            'account_code' => '401',
            'account_name' => 'Monthly Salary',
            'description' => 'Salary payment',
            'debit' => 0,
            'credit' => 1250.75,
        ], $response->json('transactions.0'));
        $this->assertSame([
            'date' => '2022-01-16',
            'account_code' => '601',
            'account_name' => 'Lunch',
            'description' => 'Lunch payment',
            'debit' => 50.25,
            'credit' => 0,
        ], $response->json('transactions.1'));
    }
}

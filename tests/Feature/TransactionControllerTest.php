<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_filters_and_summary_use_the_same_results(): void
    {
        $user = User::factory()->create();
        $incomeCategory = $user->categories()->create(['name' => 'Salary', 'type' => 'income']);
        $expenseCategory = $user->categories()->create(['name' => 'Meal Expense', 'type' => 'expense']);
        $incomeAccount = $user->accounts()->create(['code' => '401', 'name' => 'Monthly Salary', 'category_id' => $incomeCategory->id]);
        $expenseAccount = $user->accounts()->create(['code' => '601', 'name' => 'Lunch', 'category_id' => $expenseCategory->id]);

        $user->transactions()->create(['transaction_date' => '2022-01-10', 'account_id' => $incomeAccount->id, 'description' => 'Salary credit', 'debit' => 0, 'credit' => 1000000]);
        $user->transactions()->create(['transaction_date' => '2022-01-11', 'account_id' => $incomeAccount->id, 'description' => 'Project payment', 'debit' => 0, 'credit' => 250000]);
        $user->transactions()->create(['transaction_date' => '2022-01-12', 'account_id' => $expenseAccount->id, 'description' => 'Lunch payment', 'debit' => 50000, 'credit' => 0]);
        $user->transactions()->create(['transaction_date' => '2022-02-10', 'account_id' => $incomeAccount->id, 'description' => 'February salary', 'debit' => 0, 'credit' => 2000000]);

        $otherUser = User::factory()->create();
        $otherCategory = $otherUser->categories()->create(['name' => 'Other salary', 'type' => 'income']);
        $otherAccount = $otherUser->accounts()->create(['code' => '401', 'name' => 'Private salary', 'category_id' => $otherCategory->id]);
        $otherUser->transactions()->create([
            'transaction_date' => '2022-01-11',
            'account_id' => $otherAccount->id,
            'description' => 'Project payment',
            'debit' => 0,
            'credit' => 9000000,
        ]);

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

        $this->actingAs($user)
            ->get(route('transaksi.index', ['account_id' => $otherAccount->id]))
            ->assertSessionHasErrors('account_id');
    }

    public function test_transaction_form_shows_account_category_for_budget_matching(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => 'Meal Expense', 'type' => 'expense']);
        $user->accounts()->create(['code' => '604', 'name' => 'Lunch', 'category_id' => $category->id]);

        $response = $this->actingAs($user)->get(route('transaksi.create'));

        $response->assertOk()
            ->assertSee('604 · Lunch (Meal Expense · Pengeluaran)');
    }

    public function test_excel_export_uses_active_filters_and_keeps_debit_and_credit_columns_separate(): void
    {
        $user = User::factory()->create();
        $incomeCategory = $user->categories()->create(['name' => 'Salary', 'type' => 'income']);
        $expenseCategory = $user->categories()->create(['name' => 'Meal Expense', 'type' => 'expense']);
        $incomeAccount = $user->accounts()->create(['code' => '401', 'name' => 'Monthly Salary', 'category_id' => $incomeCategory->id]);
        $expenseAccount = $user->accounts()->create(['code' => '601', 'name' => 'Lunch', 'category_id' => $expenseCategory->id]);

        $user->transactions()->create([
            'transaction_date' => '2022-01-15',
            'account_id' => $incomeAccount->id,
            'description' => 'Salary payment',
            'debit' => 0,
            'credit' => 1250.75,
        ]);
        $user->transactions()->create([
            'transaction_date' => '2022-01-16',
            'account_id' => $expenseAccount->id,
            'description' => 'Lunch payment',
            'debit' => 50.25,
            'credit' => 0,
        ]);
        $user->transactions()->create([
            'transaction_date' => '2022-02-15',
            'account_id' => $incomeAccount->id,
            'description' => 'February salary payment',
            'debit' => 0,
            'credit' => 2000,
        ]);

        $otherUser = User::factory()->create();
        $otherCategory = $otherUser->categories()->create(['name' => 'Other salary', 'type' => 'income']);
        $otherAccount = $otherUser->accounts()->create(['code' => '401', 'name' => 'Private salary', 'category_id' => $otherCategory->id]);
        $otherUser->transactions()->create([
            'transaction_date' => '2022-01-17',
            'account_id' => $otherAccount->id,
            'description' => 'Private payment',
            'debit' => 0,
            'credit' => 10000000,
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

    public function test_transaction_owner_is_authenticated_user_and_cross_user_records_are_protected(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownerCategory = $owner->categories()->create(['name' => 'Income', 'type' => 'income']);
        $ownerAccount = $owner->accounts()->create(['code' => '401', 'name' => 'Salary', 'category_id' => $ownerCategory->id]);
        $otherCategory = $otherUser->categories()->create(['name' => 'Private', 'type' => 'income']);
        $otherAccount = $otherUser->accounts()->create(['code' => '401', 'name' => 'Private account', 'category_id' => $otherCategory->id]);
        $otherTransaction = $otherUser->transactions()->create([
            'transaction_date' => '2022-01-01',
            'account_id' => $otherAccount->id,
            'description' => 'Private transaction',
            'debit' => 0,
            'credit' => 50,
        ]);

        $this->actingAs($owner)
            ->post(route('transaksi.store'), [
                'account_id' => $ownerAccount->id,
                'date' => '2022-01-02',
                'description' => 'My transaction',
                'amount' => 100,
                'user_id' => $otherUser->id,
            ])
            ->assertRedirect(route('transaksi.index'));

        $this->assertDatabaseHas('transactions', [
            'description' => 'My transaction',
            'user_id' => $owner->id,
        ]);

        $this->actingAs($owner)
            ->get(route('transaksi.edit', $otherTransaction))
            ->assertNotFound();

        $this->actingAs($owner)
            ->put(route('transaksi.update', $otherTransaction), [
                'account_id' => $ownerAccount->id,
                'date' => '2022-01-03',
                'description' => 'Hijacked transaction',
                'amount' => 100,
            ])
            ->assertNotFound();

        $this->actingAs($owner)
            ->delete(route('transaksi.destroy', $otherTransaction))
            ->assertNotFound();

        $this->assertModelExists($otherTransaction);
    }

    public function test_transaction_cannot_use_another_users_account(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = $otherUser->categories()->create(['name' => 'Private income', 'type' => 'income']);
        $account = $otherUser->accounts()->create(['code' => '401', 'name' => 'Private account', 'category_id' => $category->id]);

        $this->actingAs($owner)
            ->post(route('transaksi.store'), [
                'account_id' => $account->id,
                'date' => '2022-01-02',
                'description' => 'Invalid transaction',
                'amount' => 100,
            ])
            ->assertSessionHasErrors('account_id');

        $this->assertDatabaseMissing('transactions', ['description' => 'Invalid transaction']);
    }
}

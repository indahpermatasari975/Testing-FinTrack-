<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_accounts_can_be_searched_by_code_or_name_and_filtered_by_category(): void
    {
        $user = User::factory()->create();
        $incomeCategory = Category::create(['name' => 'Salary', 'type' => 'income']);
        $expenseCategory = Category::create(['name' => 'Transport Expense', 'type' => 'expense']);
        $salaryAccount = Account::create(['code' => '401', 'name' => 'Monthly Salary', 'category_id' => $incomeCategory->id]);
        Account::create(['code' => '601', 'name' => 'Bus Fare', 'category_id' => $expenseCategory->id]);

        $response = $this->actingAs($user)
            ->get(route('akun.index', ['search' => '401', 'category_id' => $incomeCategory->id]));

        $response->assertOk()
            ->assertSee('Monthly Salary')
            ->assertDontSee('Bus Fare')
            ->assertViewHas('accounts', function ($accounts) use ($salaryAccount): bool {
                return $accounts->total() === 1
                    && $accounts->first()->is($salaryAccount);
            });

        $this->actingAs($user)
            ->get(route('akun.index', ['search' => 'Monthly Salary']))
            ->assertOk()
            ->assertSee('Monthly Salary')
            ->assertDontSee('Bus Fare');
    }
}

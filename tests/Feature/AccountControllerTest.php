<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_accounts_can_be_searched_by_code_or_name_and_filtered_by_category(): void
    {
        $user = User::factory()->create();
        $incomeCategory = $user->categories()->create(['name' => 'Salary', 'type' => 'income']);
        $expenseCategory = $user->categories()->create(['name' => 'Transport Expense', 'type' => 'expense']);
        $salaryAccount = $user->accounts()->create(['code' => '401', 'name' => 'Monthly Salary', 'category_id' => $incomeCategory->id]);
        $user->accounts()->create(['code' => '601', 'name' => 'Bus Fare', 'category_id' => $expenseCategory->id]);
        $otherUser = User::factory()->create();
        $otherCategory = $otherUser->categories()->create(['name' => 'Private income', 'type' => 'income']);
        $otherUser->accounts()->create(['code' => '401', 'name' => 'Private salary', 'category_id' => $otherCategory->id]);

        $response = $this->actingAs($user)
            ->get(route('akun.index', ['search' => '401', 'category_id' => $incomeCategory->id]));

        $response->assertOk()
            ->assertSee('Monthly Salary')
            ->assertDontSee('Bus Fare')
            ->assertDontSee('Private salary')
            ->assertViewHas('accounts', function ($accounts) use ($salaryAccount): bool {
                return $accounts->total() === 1
                    && $accounts->first()->is($salaryAccount);
            });

        $this->actingAs($user)
            ->get(route('akun.index', ['search' => 'Monthly Salary']))
            ->assertOk()
            ->assertSee('Monthly Salary')
            ->assertDontSee('Bus Fare')
            ->assertDontSee('Private salary');
    }

    public function test_users_cannot_access_another_users_account_or_category(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = $otherUser->categories()->create(['name' => 'Private category', 'type' => 'income']);
        $account = $otherUser->accounts()->create(['code' => '401', 'name' => 'Private account', 'category_id' => $category->id]);

        $this->actingAs($owner)
            ->get(route('akun.edit', $account))
            ->assertNotFound();

        $this->actingAs($owner)
            ->put(route('akun.update', $account), [
                'code' => '402',
                'name' => 'Changed account',
                'category_id' => $category->id,
            ])
            ->assertNotFound();

        $this->actingAs($owner)
            ->delete(route('akun.destroy', $account))
            ->assertNotFound();

        $this->assertModelExists($account);
    }

    public function test_account_cannot_be_created_with_another_users_category(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = $otherUser->categories()->create(['name' => 'Private category', 'type' => 'income']);

        $this->actingAs($owner)
            ->post(route('akun.store'), [
                'code' => '401',
                'name' => 'Invalid account',
                'category_id' => $category->id,
            ])
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseMissing('accounts', ['name' => 'Invalid account']);
    }

    public function test_account_owner_comes_from_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = $user->categories()->create(['name' => 'My income', 'type' => 'income']);

        $this->actingAs($user)
            ->post(route('akun.store'), [
                'code' => '401',
                'name' => 'My salary',
                'category_id' => $category->id,
                'user_id' => $otherUser->id,
            ])
            ->assertRedirect(route('akun.index'));

        $this->assertDatabaseHas('accounts', [
            'name' => 'My salary',
            'user_id' => $user->id,
        ]);
    }
}

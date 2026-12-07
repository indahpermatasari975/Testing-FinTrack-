<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_budget_page_only_uses_the_authenticated_users_categories_and_transactions(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => 'Food', 'type' => 'expense']);
        $account = $user->accounts()->create(['code' => '601', 'name' => 'Meal', 'category_id' => $category->id]);
        $user->budgets()->create(['category_id' => $category->id, 'month' => 1, 'year' => 2022, 'amount' => 500000]);
        $user->transactions()->create([
            'transaction_date' => '2022-01-10',
            'account_id' => $account->id,
            'description' => 'My meal',
            'debit' => 50000,
            'credit' => 0,
        ]);

        $otherUser = User::factory()->create();
        $otherCategory = $otherUser->categories()->create(['name' => 'Private food', 'type' => 'expense']);
        $otherAccount = $otherUser->accounts()->create(['code' => '601', 'name' => 'Private meal', 'category_id' => $otherCategory->id]);
        $otherUser->budgets()->create(['category_id' => $otherCategory->id, 'month' => 1, 'year' => 2022, 'amount' => 9000000]);
        $otherUser->transactions()->create([
            'transaction_date' => '2022-01-11',
            'account_id' => $otherAccount->id,
            'description' => 'Private meal',
            'debit' => 800000,
            'credit' => 0,
        ]);

        $this->actingAs($user)
            ->get(route('anggaran.index', ['periode' => '2022-01']))
            ->assertOk()
            ->assertViewHas('totalBudget', 500000.0)
            ->assertViewHas('totalUsed', 50000.0)
            ->assertSee('Food')
            ->assertDontSee('Private food')
            ->assertSee('type="month"', false)
            ->assertSee('name="periode"', false);
    }

    public function test_budget_owner_is_authenticated_user_and_cross_user_records_are_protected(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownerCategory = $owner->categories()->create(['name' => 'Food', 'type' => 'expense']);
        $otherCategory = $otherUser->categories()->create(['name' => 'Private food', 'type' => 'expense']);
        $otherBudget = $otherUser->budgets()->create([
            'category_id' => $otherCategory->id,
            'month' => 1,
            'year' => 2022,
            'amount' => 900000,
        ]);

        $this->actingAs($owner)
            ->post(route('anggaran.store'), [
                'category_id' => $ownerCategory->id,
                'month' => 2,
                'year' => 2022,
                'amount' => 100000,
                'user_id' => $otherUser->id,
            ])
            ->assertRedirect(route('anggaran.index', ['periode' => '2022-02']));

        $this->assertDatabaseHas('budgets', [
            'category_id' => $ownerCategory->id,
            'user_id' => $owner->id,
            'amount' => 100000,
        ]);

        $this->actingAs($owner)
            ->get(route('anggaran.edit', $otherBudget))
            ->assertNotFound();

        $this->actingAs($owner)
            ->put(route('anggaran.update', $otherBudget), [
                'category_id' => $ownerCategory->id,
                'month' => 3,
                'year' => 2022,
                'amount' => 100000,
            ])
            ->assertNotFound();

        $this->actingAs($owner)
            ->delete(route('anggaran.destroy', $otherBudget))
            ->assertNotFound();

        $this->assertModelExists($otherBudget);
    }

    public function test_budget_cannot_use_another_users_category(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = $otherUser->categories()->create(['name' => 'Private food', 'type' => 'expense']);

        $this->actingAs($owner)
            ->post(route('anggaran.store'), [
                'category_id' => $category->id,
                'month' => 2,
                'year' => 2022,
                'amount' => 100000,
            ])
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseMissing('budgets', ['category_id' => $category->id]);
    }

    public function test_month_picker_accepts_a_period_without_existing_budget_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('anggaran.index', ['periode' => '2035-09']))
            ->assertOk()
            ->assertViewHas('selectedPeriod', '2035-09')
            ->assertViewHas('budgetRows', []);
    }
}

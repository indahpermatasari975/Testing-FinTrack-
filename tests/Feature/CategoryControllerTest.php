<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_can_be_searched_and_filtered_by_type(): void
    {
        $user = User::factory()->create();
        $incomeCategory = $user->categories()->create(['name' => 'Salary', 'type' => 'income']);
        $user->categories()->create(['name' => 'Meal Expense', 'type' => 'expense']);
        $otherUser = User::factory()->create();
        $otherUser->categories()->create(['name' => 'Private category', 'type' => 'income']);

        $response = $this->actingAs($user)
            ->get(route('kategori.index', ['search' => 'sal', 'type' => 'income']));

        $response->assertOk()
            ->assertSee('Salary')
            ->assertDontSee('Meal Expense')
            ->assertDontSee('Private category')
            ->assertViewHas('categories', function ($categories) use ($incomeCategory): bool {
                return $categories->total() === 1
                    && $categories->first()->is($incomeCategory);
            });
    }

    public function test_users_cannot_edit_or_delete_another_users_category(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = $otherUser->categories()->create(['name' => 'Private category', 'type' => 'expense']);

        $this->actingAs($owner)
            ->get(route('kategori.edit', $category))
            ->assertNotFound();

        $this->actingAs($owner)
            ->put(route('kategori.update', $category), [
                'name' => 'Hijacked category',
                'type' => 'expense',
            ])
            ->assertNotFound();

        $this->actingAs($owner)
            ->delete(route('kategori.destroy', $category))
            ->assertNotFound();

        $this->assertModelExists($category);
    }

    public function test_category_owner_comes_from_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)
            ->post(route('kategori.store'), [
                'name' => 'My category',
                'type' => 'expense',
                'user_id' => $otherUser->id,
            ])
            ->assertRedirect(route('kategori.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'My category',
            'user_id' => $user->id,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_can_be_searched_and_filtered_by_type(): void
    {
        $user = User::factory()->create();
        $incomeCategory = Category::create(['name' => 'Salary', 'type' => 'income']);
        Category::create(['name' => 'Meal Expense', 'type' => 'expense']);

        $response = $this->actingAs($user)
            ->get(route('kategori.index', ['search' => 'sal', 'type' => 'income']));

        $response->assertOk()
            ->assertSee('Salary')
            ->assertDontSee('Meal Expense')
            ->assertViewHas('categories', function ($categories) use ($incomeCategory): bool {
                return $categories->total() === 1
                    && $categories->first()->is($incomeCategory);
            });
    }


}

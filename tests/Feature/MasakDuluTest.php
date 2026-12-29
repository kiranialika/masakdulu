<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use App\Services\RecipeRecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasakDuluTest extends TestCase
{
    use RefreshDatabase;

    private function makeIngredient(string $name): Ingredient
    {
        return Ingredient::create(['name' => $name, 'category' => 'Sayur', 'default_unit' => 'pcs', 'estimated_price' => 5000]);
    }

    private function makeRecipe(string $title, array $ingredientNames): Recipe
    {
        $recipe = Recipe::create([
            'title' => $title, 'category' => 'Rumahan', 'cooking_minutes' => 15,
            'servings' => 2, 'instructions' => 'Masak sampai matang.',
        ]);
        foreach ($ingredientNames as $name) {
            $ingredient = Ingredient::firstOrCreate(['name' => $name], ['category' => 'Sayur', 'default_unit' => 'pcs', 'estimated_price' => 5000]);
            $recipe->ingredients()->create([
                'ingredient_id' => $ingredient->id, 'name' => $name, 'quantity' => 1, 'unit' => 'pcs',
            ]);
        }

        return $recipe;
    }

    private function addPantry(User $user, string $name, int $daysLeft, float $quantity = 2): void
    {
        $ingredient = Ingredient::firstOrCreate(['name' => $name], ['category' => 'Sayur', 'default_unit' => 'pcs', 'estimated_price' => 5000]);
        $user->pantryItems()->create([
            'ingredient_id' => $ingredient->id, 'name' => $name, 'quantity' => $quantity, 'unit' => 'pcs',
            'expiry_date' => now()->addDays($daysLeft)->toDateString(), 'location' => 'Kulkas',
            'estimated_price' => 10000,
        ]);
    }

    public function test_full_match_recipe_ranks_above_partial(): void
    {
        $user = User::factory()->create();
        $this->addPantry($user, 'Bayam', 5);
        $this->addPantry($user, 'Telur', 5);
        $full = $this->makeRecipe('Resep Lengkap', ['Bayam', 'Telur']);
        $partial = $this->makeRecipe('Resep Kurang', ['Bayam', 'Ayam']);

        $ranked = app(RecipeRecommendationService::class)->forUser($user);

        $this->assertSame($full->id, $ranked->first()['id']);
        $this->assertSame(100, $ranked->first()['match_percent']);
        $this->assertSame($partial->id, $ranked->last()['id']);
    }

    public function test_urgent_ingredient_gets_bonus(): void
    {
        $user = User::factory()->create();
        $this->addPantry($user, 'Bayam', 1); // mau kedaluwarsa
        $this->addPantry($user, 'Telur', 10);
        $urgentRecipe = $this->makeRecipe('Pakai Bayam', ['Bayam']);
        $this->makeRecipe('Pakai Telur', ['Telur']);

        $ranked = app(RecipeRecommendationService::class)->forUser($user);

        $this->assertSame($urgentRecipe->id, $ranked->first()['id']);
        $this->assertCount(1, $ranked->first()['urgent_ingredients']);
        $this->assertGreaterThan($ranked->last()['score'], $ranked->first()['score']);
    }

    public function test_expiry_statuses(): void
    {
        $user = User::factory()->create();
        $this->addPantry($user, 'Segar', 10);
        $this->addPantry($user, 'Perhatian', 2);
        $this->addPantry($user, 'Basi', -1);

        $items = $user->pantryItems()->get()->keyBy('name');
        $this->assertSame('segar', $items['Segar']->status);
        $this->assertSame('perhatian', $items['Perhatian']->status);
        $this->assertSame('kedaluwarsa', $items['Basi']->status);
    }

    public function test_cooking_deducts_stock_and_logs_impact(): void
    {
        $user = User::factory()->create();
        $this->addPantry($user, 'Bayam', 1, quantity: 1);
        $recipe = $this->makeRecipe('Sayur Bayam', ['Bayam']);

        $this->actingAs($user)->post(route('recipes.cook', $recipe))->assertRedirect(route('dashboard'));

        $this->assertSame(0, $user->pantryItems()->count());
        $this->assertDatabaseHas('cooking_logs', [
            'user_id' => $user->id, 'recipe_id' => $recipe->id, 'rescued_items_count' => 1,
        ]);
    }

    public function test_user_cannot_touch_other_users_pantry(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->addPantry($owner, 'Bayam', 5);
        $item = $owner->pantryItems()->first();

        $this->actingAs($other)->delete(route('pantry.destroy', $item))->assertForbidden();
        $this->actingAs($other)->put(route('pantry.update', $item), [
            'name' => 'X', 'quantity' => 1, 'unit' => 'pcs',
            'expiry_date' => now()->addDays(3)->toDateString(), 'location' => 'Kulkas',
        ])->assertForbidden();
        $this->assertDatabaseHas('pantry_items', ['id' => $item->id]);
    }

    public function test_admin_route_is_admin_only(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->get(route('admin.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.index'))->assertOk();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}

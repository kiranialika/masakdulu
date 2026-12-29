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

    public function test_seeded_templates_carry_shelf_life_per_ingredient(): void
    {
        $this->seed();

        // Template tambah cepat mengambil nilai ini untuk mengisi tanggal
        // kedaluwarsa otomatis (hari ini + shelf_life_days).
        $this->assertSame(3, Ingredient::where('name', 'Bayam')->value('shelf_life_days'));
        $this->assertSame(3, Ingredient::where('name', 'Kangkung')->value('shelf_life_days'));
        $this->assertSame(2, Ingredient::where('name', 'Ayam')->value('shelf_life_days'));
        $this->assertSame(14, Ingredient::where('name', 'Telur')->value('shelf_life_days'));
        $this->assertSame(90, Ingredient::where('name', 'Beras')->value('shelf_life_days'));
        $this->assertSame(32, Ingredient::count());
        $this->assertSame(0, Ingredient::where('shelf_life_days', '<', 1)->count());

        // Setiap resep ter-seed punya foto lokal yang benar-benar ada.
        $this->assertSame(20, Recipe::count());
        foreach (Recipe::all() as $recipe) {
            $this->assertNotEmpty($recipe->image_url, $recipe->title);
            $this->assertFileExists(public_path(ltrim($recipe->image_url, '/')), $recipe->title);
        }
    }

    public function test_admin_can_store_ingredient_with_shelf_life(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.ingredients.store'), [
            'name' => 'Sawi Hijau', 'category' => 'Sayur', 'default_unit' => 'ikat',
            'estimated_price' => 4000, 'shelf_life_days' => 3,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ingredients', ['name' => 'Sawi Hijau', 'shelf_life_days' => 3]);
    }

    public function test_admin_shelf_life_must_be_between_1_and_365(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $base = ['category' => 'Sayur', 'default_unit' => 'ikat', 'estimated_price' => 4000];

        $this->actingAs($admin)->post(route('admin.ingredients.store'),
            [...$base, 'name' => 'Bahan Nol Hari', 'shelf_life_days' => 0])
            ->assertSessionHasErrors('shelf_life_days');
        $this->actingAs($admin)->post(route('admin.ingredients.store'),
            [...$base, 'name' => 'Bahan Setahun Lebih', 'shelf_life_days' => 366])
            ->assertSessionHasErrors('shelf_life_days');

        $this->assertDatabaseMissing('ingredients', ['name' => 'Bahan Nol Hari']);
        $this->assertDatabaseMissing('ingredients', ['name' => 'Bahan Setahun Lebih']);
    }
}

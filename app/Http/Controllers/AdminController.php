<?php
namespace App\Http\Controllers;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Index', [
            'stats' => [
                'users' => User::count(),
                'recipes' => Recipe::count(),
                'ingredients' => Ingredient::count(),
            ],
            'recipes' => Recipe::withCount('ingredients')->latest()->get(),
            'ingredients' => Ingredient::orderBy('name')->get(),
        ]);
    }

    public function storeRecipe(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'category' => ['required', 'string', 'max:50'],
            'cooking_minutes' => ['required', 'integer', 'min:1'],
            'servings' => ['required', 'integer', 'min:1'],
            'instructions' => ['required', 'string'],
            'ingredients_text' => ['required', 'string'],
        ]);
        $recipe = Recipe::create(collect($data)->except('ingredients_text')->all());
        foreach (preg_split('/\r?\n/', $data['ingredients_text']) as $line) {
            $line = trim($line);
            if ($line === '') continue;
            $ingredient = Ingredient::whereRaw('LOWER(name) = ?', [mb_strtolower($line)])->first();
            $recipe->ingredients()->create([
                'ingredient_id' => $ingredient?->id,
                'name' => $ingredient?->name ?? $line,
                'quantity' => 1,
                'unit' => $ingredient?->default_unit ?? 'pcs',
            ]);
        }
        return back()->with('success', 'Resep ditambahkan.');
    }

    public function updateRecipe(Request $request, Recipe $recipe)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:50'],
            'cooking_minutes' => ['required', 'integer', 'min:1'],
        ]);
        $recipe->update($data);
        return back()->with('success', 'Resep diperbarui.');
    }

    public function destroyRecipe(Recipe $recipe)
    {
        $recipe->delete();
        return back()->with('success', 'Resep dihapus.');
    }

    public function storeIngredient(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:ingredients,name'],
            'category' => ['required', 'string', 'max:50'],
            'default_unit' => ['required', 'string', 'max:30'],
            'estimated_price' => ['required', 'integer', 'min:0'],
            'shelf_life_days' => ['required', 'integer', 'min:1', 'max:365'],
        ], [], [
            'shelf_life_days' => 'perkiraan umur simpan (hari)',
        ]);
        Ingredient::create($data);
        return back()->with('success', 'Bahan katalog ditambahkan.');
    }

    public function destroyIngredient(Ingredient $ingredient)
    {
        $ingredient->delete();
        return back()->with('success', 'Bahan katalog dihapus.');
    }
}

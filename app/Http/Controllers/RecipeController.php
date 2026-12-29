<?php
namespace App\Http\Controllers;
use App\Models\Recipe;
use App\Services\RecipeRecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class RecipeController extends Controller
{
    public function index(Request $request, RecipeRecommendationService $service)
    {
        return Inertia::render('Recipes/Index', [
            'recipes' => $service->forUser($request->user()),
        ]);
    }

    public function show(Request $request, Recipe $recipe, RecipeRecommendationService $service)
    {
        $ranked = $service->forUser($request->user(), collect([$recipe->load('ingredients')]))->first();
        return Inertia::render('Recipes/Show', [
            'recipe' => [...$ranked, 'instructions' => $recipe->instructions],
        ]);
    }

    public function addMissingToShopping(Request $request, Recipe $recipe, RecipeRecommendationService $service)
    {
        $ranked = $service->forUser($request->user(), collect([$recipe->load('ingredients')]))->first();
        foreach ($ranked['missing_ingredients'] as $missing) {
            $request->user()->shoppingListItems()->firstOrCreate(
                ['name' => $missing['name'], 'is_checked' => false],
                ['quantity' => $missing['quantity'], 'unit' => $missing['unit']]
            );
        }
        return redirect()->route('shopping.index')->with('success', 'Bahan yang kurang ditambahkan ke daftar belanja.');
    }

    public function cook(Request $request, Recipe $recipe, RecipeRecommendationService $service)
    {
        $user = $request->user();
        $saved = 0;
        $rescued = 0;

        DB::transaction(function () use ($user, $recipe, $service, &$saved, &$rescued) {
            foreach ($recipe->ingredients as $need) {
                $item = $user->pantryItems()->get()
                    ->filter(fn ($i) => $i->status !== 'kedaluwarsa' && $service->matches($i, $need->ingredient_id, $need->name))
                    ->sortBy('expiry_date')->first();
                if (! $item) {
                    continue;
                }
                $usedRatio = min(1, $need->quantity / max(0.01, $item->quantity));
                $saved += (int) round(($item->estimated_price ?? 0) * $usedRatio);
                if ($item->days_left <= 2) {
                    $rescued++;
                }
                $remaining = round($item->quantity - $need->quantity, 2);
                if ($remaining <= 0) {
                    $item->delete();
                } else {
                    $item->update(['quantity' => $remaining]);
                }
            }
            $user->cookingLogs()->create([
                'recipe_id' => $recipe->id,
                'cooked_at' => now(),
                'saved_estimated_amount' => $saved,
                'rescued_items_count' => $rescued,
            ]);
        });

        return redirect()->route('dashboard')->with('success', "Mantap, {$recipe->title} tercatat sudah dimasak dan stok berkurang.");
    }
}

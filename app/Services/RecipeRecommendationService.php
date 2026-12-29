<?php

namespace App\Services;

use App\Models\PantryItem;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Mesin rekomendasi berbasis aturan transparan (bukan AI generatif).
 *
 * Rumus:
 * - match_percent = bahan wajib yang tersedia di stok (belum kedaluwarsa)
 *   dibagi total bahan wajib, dikali 100.
 * - score = match_percent + (jumlah bahan cocok yang kedaluwarsa <= 2 hari x 5)
 *   - (jumlah bahan wajib yang kurang x 2).
 * Resep diurutkan dari score tertinggi.
 */
class RecipeRecommendationService
{
    public function forUser(User $user, ?Collection $recipes = null): Collection
    {
        $pantry = $user->pantryItems()->get()
            ->filter(fn (PantryItem $item) => $item->status !== 'kedaluwarsa' && $item->quantity > 0);

        $recipes ??= Recipe::with('ingredients')->get();

        return $recipes->map(function (Recipe $recipe) use ($pantry) {
            $required = $recipe->ingredients->where('is_optional', false);
            $available = [];
            $missing = [];
            $urgent = [];

            foreach ($recipe->ingredients as $need) {
                $match = $pantry->first(fn (PantryItem $item) => $this->matches($item, $need->ingredient_id, $need->name));
                $row = [
                    'id' => $need->id,
                    'name' => $need->name,
                    'quantity' => (float) $need->quantity,
                    'unit' => $need->unit,
                    'is_optional' => (bool) $need->is_optional,
                    'available' => (bool) $match,
                    'pantry_item_id' => $match?->id,
                    'days_left' => $match?->days_left,
                ];
                if ($match) {
                    $available[] = $row;
                    if ($match->days_left <= 2) {
                        $urgent[] = $row;
                    }
                } elseif (! $need->is_optional) {
                    $missing[] = $row;
                }
            }

            $requiredCount = max(1, $required->count());
            $availableRequired = collect($available)->where('is_optional', false)->count();
            $matchPercent = (int) round($availableRequired / $requiredCount * 100);
            $score = $matchPercent + count($urgent) * 5 - count($missing) * 2;

            return [
                'id' => $recipe->id,
                'title' => $recipe->title,
                'description' => $recipe->description,
                'category' => $recipe->category,
                'cooking_minutes' => $recipe->cooking_minutes,
                'servings' => $recipe->servings,
                'image_url' => $recipe->image_url,
                'match_percent' => $matchPercent,
                'score' => $score,
                'available_ingredients' => $available,
                'missing_ingredients' => $missing,
                'urgent_ingredients' => $urgent,
            ];
        })->sortByDesc(fn ($r) => [$r['score'], $r['match_percent']])->values();
    }

    public function matches(PantryItem $item, ?int $ingredientId, string $name): bool
    {
        if ($ingredientId && $item->ingredient_id) {
            return $item->ingredient_id === $ingredientId;
        }

        return mb_strtolower(trim($item->name)) === mb_strtolower(trim($name));
    }
}

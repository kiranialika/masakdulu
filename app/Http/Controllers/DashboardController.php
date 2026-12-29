<?php
namespace App\Http\Controllers;
use App\Services\RecipeRecommendationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke(Request $request, RecipeRecommendationService $service)
    {
        $user = $request->user();
        $items = $user->pantryItems()->orderBy('expiry_date')->get();
        $logs = $user->cookingLogs();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total' => $items->count(),
                'segar' => $items->where('status', 'segar')->count(),
                'perhatian' => $items->where('status', 'perhatian')->count(),
                'kedaluwarsa' => $items->where('status', 'kedaluwarsa')->count(),
            ],
            'urgentItems' => $items->whereIn('status', ['perhatian', 'kedaluwarsa'])->take(5)->values(),
            'recommendations' => $service->forUser($user)->take(3),
            'impact' => [
                'rescued_items' => (int) $logs->sum('rescued_items_count'),
                'saved_amount' => (int) $logs->sum('saved_estimated_amount'),
                'cooked_count' => $logs->count(),
            ],
        ]);
    }
}

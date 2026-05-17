<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();

        $favCount        = $user->favorites()->count();
        $planCount       = $user->mealPlans()->count();
        $recentFavorites = $user->favorites()->latest('favorites.created_at')->take(3)->get();

        $recommended = Recipe::query()
            ->when($user->favorite_cuisine, fn($q) => $q->where('cuisine', $user->favorite_cuisine))
            ->inRandomOrder()
            ->first()
            ?? Recipe::inRandomOrder()->first();

        // Actual weekly nutrition: sum of all planned meals for the current week
        $weekStart = Carbon::now()->startOfWeek()->toDateString();
        $weeklyPlan = $user->mealPlans()->where('week_start', $weekStart)->first();

        $nutrition        = ['calories' => 0, 'protein' => 0, 'carbs' => 0, 'fat' => 0];
        $plannedMeals     = 0;
        $hasWeeklyPlan    = false;
        $cuisineBreakdown = collect();

        if ($weeklyPlan) {
            $items = $weeklyPlan->items()->with('recipe:id,cuisine,calories,protein,carbs,fat')->get();
            $plannedMeals  = $items->count();
            $hasWeeklyPlan = $plannedMeals > 0;
            foreach ($items as $item) {
                if (!$item->recipe) continue;
                $nutrition['calories'] += $item->recipe->calories;
                $nutrition['protein']  += $item->recipe->protein;
                $nutrition['carbs']    += $item->recipe->carbs;
                $nutrition['fat']      += $item->recipe->fat;
            }

            // Cuisine distribution across the planned meals (top 5)
            if ($plannedMeals > 0) {
                $cuisineBreakdown = $items
                    ->groupBy(fn($i) => $i->recipe?->cuisine ?: 'Other')
                    ->map(fn($group) => [
                        'count'      => $group->count(),
                        'percentage' => (int) round(($group->count() / $plannedMeals) * 100),
                    ])
                    ->sortByDesc('count')
                    ->take(5);
            }
        }

        return view('dashboard', compact(
            'user', 'favCount', 'planCount', 'recentFavorites', 'recommended',
            'nutrition', 'plannedMeals', 'hasWeeklyPlan', 'cuisineBreakdown'
        ));
    }
}

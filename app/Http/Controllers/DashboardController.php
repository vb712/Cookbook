<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();

        $favCount = $user->favorites()->count();
        $planCount = $user->mealPlans()->count();
        $recentFavorites = $user->favorites()->latest('favorites.created_at')->take(3)->get();
        $recommended = Recipe::query()
            ->when($user->favorite_cuisine, fn($q) => $q->where('cuisine', $user->favorite_cuisine))
            ->inRandomOrder()
            ->first()
            ?? Recipe::inRandomOrder()->first();

        // Mock weekly nutrition totals (would come from completed meal plan items in production)
        $nutrition = [
            'calories' => $favCount * 420,
            'protein'  => $favCount * 22,
            'carbs'    => $favCount * 48,
            'fat'      => $favCount * 14,
        ];

        return view('dashboard', compact('user', 'favCount', 'planCount', 'recentFavorites', 'recommended', 'nutrition'));
    }
}

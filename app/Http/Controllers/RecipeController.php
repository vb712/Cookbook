<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    public function show(Recipe $recipe): View
    {
        $recipe->load('ingredients');

        $similar = Recipe::query()
            ->where('id', '!=', $recipe->id)
            ->where('cuisine', $recipe->cuisine)
            ->inRandomOrder()
            ->take(3)
            ->get();

        $isFavorited = Auth::check()
            ? Auth::user()->favorites()->where('recipe_id', $recipe->id)->exists()
            : false;

        return view('recipe-detail', compact('recipe', 'similar', 'isFavorited'));
    }

    public function toggleFavorite(Recipe $recipe): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $exists = $user->favorites()->where('recipe_id', $recipe->id)->exists();
        if ($exists) {
            $user->favorites()->detach($recipe->id);
            $state = 'removed';
        } else {
            $user->favorites()->attach($recipe->id);
            $state = 'added';
        }

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['state' => $state, 'favorited' => !$exists]);
        }
        return back()->with('status', "Favorite {$state}");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->only(['q', 'cuisine', 'meal_type', 'ingredients']);

        if (isset($filters['ingredients']) && is_string($filters['ingredients'])) {
            $filters['ingredients'] = array_filter(array_map('trim', explode(',', $filters['ingredients'])));
        }

        $recipes = Recipe::query()
            ->filter($filters)
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $cuisines  = Recipe::query()->select('cuisine')->distinct()->orderBy('cuisine')->pluck('cuisine');
        $mealTypes = ['breakfast', 'lunch', 'dinner', 'snack'];

        return view('explore', compact('recipes', 'filters', 'cuisines', 'mealTypes'));
    }
}

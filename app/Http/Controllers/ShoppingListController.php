<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\MealPlan;
use App\Models\ShoppingList;
use App\Models\ShoppingListItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ShoppingListController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $list = $user->shoppingLists()->latest('id')->first();

        if (!$list) {
            $list = $user->shoppingLists()->create(['name' => 'My Shopping List']);
        }

        $itemsByCategory = $list->items()->orderBy('is_completed')->orderBy('ingredient_name')->get()
            ->groupBy(fn($i) => $i->category ?: 'other');

        return view('shopping-list', compact('list', 'itemsByCategory'));
    }

    public function toggle(Request $request, ShoppingListItem $item): JsonResponse
    {
        abort_unless($item->shoppingList->user_id === Auth::id(), 403);
        $item->update(['is_completed' => !$item->is_completed]);
        return response()->json(['ok' => true, 'completed' => $item->is_completed]);
    }

    public function generate(): RedirectResponse
    {
        $user = Auth::user();
        $weekStart = Carbon::now()->startOfWeek()->toDateString();
        $plan = MealPlan::where('user_id', $user->id)->where('week_start', $weekStart)->first();

        $list = $user->shoppingLists()->create([
            'name'         => 'Week of '.now()->startOfWeek()->format('M j'),
            'meal_plan_id' => $plan?->id,
        ]);

        if ($plan) {
            $recipeIds = $plan->items()->pluck('recipe_id');
            $ingredients = Ingredient::query()
                ->whereHas('recipes', fn($q) => $q->whereIn('recipes.id', $recipeIds))
                ->with(['recipes' => fn($q) => $q->whereIn('recipes.id', $recipeIds)])
                ->get();

            foreach ($ingredients as $ing) {
                $list->items()->create([
                    'ingredient_name' => $ing->name,
                    'quantity'        => null,
                    'category'        => $ing->category ?: 'other',
                ]);
            }
        }

        return redirect()->route('shopping-list');
    }
}

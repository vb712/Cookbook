<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use App\Models\MealPlanItem;
use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MealPlannerController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $weekStart = Carbon::now()->startOfWeek();

        $plan = MealPlan::firstOrCreate(
            ['user_id' => $user->id, 'week_start' => $weekStart->toDateString()],
        );

        $items = $plan->items()->with('recipe:id,title,slug,image,cook_time,calories,cuisine')->get()
            ->map(fn($i) => [
                'day' => $i->day,
                'meal' => $i->meal_time,
                'recipe' => $i->recipe ? [
                    'id'    => $i->recipe->id,
                    'title' => $i->recipe->title,
                    'image' => $i->recipe->image,
                    'slug'  => $i->recipe->slug,
                ] : null,
            ])
            ->values();

        // Take up to 10 recipes per cuisine — diverse library instead of 48 random
        $allRecipes = Recipe::query()
            ->select('id', 'title', 'slug', 'image', 'cuisine', 'cook_time')
            ->orderBy('cuisine')
            ->orderBy('title')
            ->get();

        $recipes = $allRecipes
            ->groupBy('cuisine')
            ->map(fn($group) => $group->take(10))
            ->flatten(1)
            ->values()
            ->map(fn($r) => [
                'id'      => $r->id,
                'title'   => $r->title,
                'image'   => $r->image,
                'slug'    => $r->slug,
                'cuisine' => $r->cuisine,
            ]);

        $cuisines = $allRecipes->pluck('cuisine')->unique()->sort()->values();

        return view('planner', [
            'plan'     => $plan,
            'items'    => $items,
            'recipes'  => $recipes,
            'cuisines' => $cuisines,
            'week'     => $weekStart,
        ]);
    }

    public function place(Request $request): JsonResponse
    {
        $data = $request->validate([
            'day'       => 'required|integer|between:0,6',
            'meal_time' => 'required|in:breakfast,lunch,dinner',
            'recipe_id' => 'required|exists:recipes,id',
        ]);

        $user = Auth::user();
        $weekStart = Carbon::now()->startOfWeek();
        $plan = MealPlan::firstOrCreate(
            ['user_id' => $user->id, 'week_start' => $weekStart->toDateString()],
        );

        MealPlanItem::updateOrCreate(
            ['meal_plan_id' => $plan->id, 'day' => $data['day'], 'meal_time' => $data['meal_time']],
            ['recipe_id' => $data['recipe_id']],
        );

        return response()->json(['ok' => true]);
    }

    public function remove(Request $request): JsonResponse
    {
        $data = $request->validate([
            'day'       => 'required|integer|between:0,6',
            'meal_time' => 'required|in:breakfast,lunch,dinner',
        ]);

        $user = Auth::user();
        $weekStart = Carbon::now()->startOfWeek();
        $plan = MealPlan::where('user_id', $user->id)->where('week_start', $weekStart->toDateString())->first();
        if ($plan) {
            $plan->items()->where('day', $data['day'])->where('meal_time', $data['meal_time'])->delete();
        }
        return response()->json(['ok' => true]);
    }

    /**
     * Bulk-replace the current week's plan in one atomic transaction.
     * Used by "Generate AI Plan" so persistence doesn't race against page navigation.
     */
    public function placeBulk(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items'             => 'required|array|min:1|max:21',
            'items.*.day'       => 'required|integer|between:0,6',
            'items.*.meal_time' => 'required|in:breakfast,lunch,dinner',
            'items.*.recipe_id' => 'required|exists:recipes,id',
            'replace'           => 'sometimes|boolean',
        ]);

        $user = Auth::user();
        $weekStart = Carbon::now()->startOfWeek();
        $plan = MealPlan::firstOrCreate(
            ['user_id' => $user->id, 'week_start' => $weekStart->toDateString()],
        );

        $replace = $data['replace'] ?? true;

        $count = DB::transaction(function () use ($plan, $data, $replace) {
            if ($replace) {
                $plan->items()->delete();
            }
            $n = 0;
            foreach ($data['items'] as $item) {
                MealPlanItem::updateOrCreate(
                    ['meal_plan_id' => $plan->id, 'day' => $item['day'], 'meal_time' => $item['meal_time']],
                    ['recipe_id' => $item['recipe_id']],
                );
                $n++;
            }
            return $n;
        });

        return response()->json(['ok' => true, 'count' => $count]);
    }
}

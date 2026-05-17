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

        $recipes = Recipe::query()
            ->select('id', 'title', 'slug', 'image', 'cuisine', 'cook_time')
            ->when($user->favorite_cuisine, fn($q) => $q->orderByRaw("cuisine = ? DESC", [$user->favorite_cuisine]))
            ->inRandomOrder()
            ->take(48)
            ->get()
            ->map(fn($r) => [
                'id'      => $r->id,
                'title'   => $r->title,
                'image'   => $r->image,
                'slug'    => $r->slug,
                'cuisine' => $r->cuisine,
            ]);

        return view('planner', [
            'plan'    => $plan,
            'items'   => $items,
            'recipes' => $recipes,
            'week'    => $weekStart,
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
}

<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MealPlannerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ShoppingListController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/',                  LandingController::class)->name('landing');
Route::get('/explore',           ExploreController::class)->name('explore');
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');
Route::view('/styleguide', 'styleguide')->name('styleguide');

// Authenticated
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::post('/recipes/{recipe}/favorite', [RecipeController::class, 'toggleFavorite'])->name('recipes.favorite');

    Route::get('/planner',             [MealPlannerController::class, 'index'])->name('planner');
    Route::post('/planner/place',      [MealPlannerController::class, 'place'])->name('planner.place');
    Route::post('/planner/place-bulk', [MealPlannerController::class, 'placeBulk'])->name('planner.place-bulk');
    Route::post('/planner/remove',     [MealPlannerController::class, 'remove'])->name('planner.remove');

    Route::get('/favorites', FavoritesController::class)->name('favorites');

    Route::get('/shopping-list',                            [ShoppingListController::class, 'index'])->name('shopping-list');
    Route::post('/shopping-list/generate',                  [ShoppingListController::class, 'generate'])->name('shopping-list.generate');
    Route::post('/shopping-list/items/{item}/toggle',       [ShoppingListController::class, 'toggle'])->name('shopping-list.toggle');

    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // AI endpoints
    Route::prefix('ai')->group(function () {
        Route::post('/generate-recipe', [AiController::class, 'generateRecipe'])->name('ai.recipe');
        Route::post('/substitute',      [AiController::class, 'substitute'])->name('ai.substitute');
        Route::post('/meal-plan',       [AiController::class, 'mealPlan'])->name('ai.meal-plan');
        Route::post('/chat',            [AiController::class, 'chat'])->name('ai.chat');
    });
});

require __DIR__.'/auth.php';

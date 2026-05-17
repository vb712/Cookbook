<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TheMealDBSeeder extends Seeder
{
    private string $base = 'https://www.themealdb.com/api/json/v1/1';

    public function run(): void
    {
        $this->command->info('Fetching categories from TheMealDB…');
        $cats = Http::timeout(30)->get("{$this->base}/list.php?c=list")->json('meals') ?? [];

        $total = 0;
        foreach ($cats as $c) {
            $catName = $c['strCategory'] ?? null;
            if (!$catName) continue;

            $this->command->info("  → category: {$catName}");
            $list = Http::timeout(30)->get("{$this->base}/filter.php?c={$catName}")->json('meals') ?? [];

            foreach (array_slice($list, 0, 12) as $stub) {
                usleep(200_000); // 200 ms pacing
                try {
                    $resp = Http::timeout(30)->get("{$this->base}/lookup.php?i={$stub['idMeal']}");
                    $m = $resp->json('meals.0');
                    if (!$m) continue;
                    $this->import($m);
                    $total++;
                } catch (\Throwable $e) {
                    $this->command->warn("    skip {$stub['strMeal']}: {$e->getMessage()}");
                }
            }
        }

        $this->command->info("Seeded {$total} recipes.");
    }

    private function import(array $m): void
    {
        $steps = array_values(array_filter(array_map('trim',
            preg_split('/\r?\n|\r/', $m['strInstructions'] ?? '')
        )));

        $recipe = Recipe::firstOrCreate(
            ['title' => $m['strMeal']],
            [
                'slug'         => Str::slug($m['strMeal']),
                'description'  => Str::limit(strip_tags($m['strInstructions'] ?? ''), 220),
                'image'        => $m['strMealThumb'] ?? null,
                'cook_time'    => $this->randomCookTime(),
                'calories'     => rand(280, 720),
                'protein'      => rand(10, 45),
                'carbs'        => rand(20, 90),
                'fat'          => rand(5, 35),
                'instructions' => $steps,
                'meal_type'    => $this->mealType($m['strCategory'] ?? ''),
                'cuisine'      => $m['strArea'] ?? 'International',
            ]
        );

        for ($i = 1; $i <= 20; $i++) {
            $name = trim($m["strIngredient{$i}"] ?? '');
            $qty  = trim($m["strMeasure{$i}"]    ?? '');
            if ($name === '') break;
            $ing = Ingredient::firstOrCreate(['name' => Str::lower($name)]);
            $recipe->ingredients()->syncWithoutDetaching([
                $ing->id => ['quantity' => $qty !== '' ? $qty : '1'],
            ]);
        }
    }

    private function mealType(string $cat): string
    {
        return match (Str::lower($cat)) {
            'breakfast'                       => 'breakfast',
            'dessert', 'starter', 'side'      => 'snack',
            default                            => 'dinner',
        };
    }

    private function randomCookTime(): int
    {
        return [15, 20, 25, 30, 35, 40, 45, 60][array_rand([15, 20, 25, 30, 35, 40, 45, 60])];
    }
}

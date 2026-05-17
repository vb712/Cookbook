<?php

namespace App\Console\Commands;

use App\Models\Ingredient;
use App\Services\GeminiService;
use Illuminate\Console\Command;

class CategorizeIngredients extends Command
{
    protected $signature = 'ingredients:categorize {--force : recategorize even if already classified}';
    protected $description = 'Classify ingredients into shopping categories via Gemini';

    public function handle(GeminiService $gemini): int
    {
        $schema = [
            'type' => 'object',
            'properties' => [
                'items' => [
                    'type'  => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'name'     => ['type' => 'string'],
                            'category' => [
                                'type' => 'string',
                                'enum' => ['vegetables', 'dairy', 'protein', 'grains', 'spices', 'condiments', 'other'],
                            ],
                        ],
                        'required' => ['name', 'category'],
                    ],
                ],
            ],
            'required' => ['items'],
        ];

        $query = Ingredient::query();
        if (!$this->option('force')) {
            $query->whereNull('category');
        }
        $names = $query->pluck('name')->toArray();

        if (empty($names)) {
            $this->info('No ingredients need categorization.');
            return self::SUCCESS;
        }

        $this->info('Classifying ' . count($names) . ' ingredients via Gemini Flash…');
        $bar = $this->output->createProgressBar(count(array_chunk($names, 80)));
        $bar->start();

        $updated = 0;
        foreach (array_chunk($names, 80) as $chunk) {
            $prompt = "Classify each ingredient into ONE of: vegetables, dairy, protein, grains, spices, condiments, other. "
                    . "Use 'other' only when truly ambiguous (e.g., generic items like 'water'). "
                    . "Return all inputs. Input: " . implode(', ', $chunk);

            $result = $gemini->generateStructured($prompt, $schema);
            foreach ($result['items'] ?? [] as $item) {
                if (isset($item['name'], $item['category'])) {
                    Ingredient::where('name', strtolower($item['name']))
                        ->update(['category' => $item['category']]);
                    $updated++;
                }
            }
            $bar->advance();
            usleep(500_000);
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Updated category on {$updated} ingredients.");
        return self::SUCCESS;
    }
}

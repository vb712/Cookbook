<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use App\Services\GroqService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AiController extends Controller
{
    public function generateRecipe(Request $request, GeminiService $gemini): JsonResponse
    {
        $schema = [
            'type' => 'object',
            'properties' => [
                'title'        => ['type' => 'string'],
                'description'  => ['type' => 'string'],
                'cook_time'    => ['type' => 'integer'],
                'calories'     => ['type' => 'integer'],
                'protein'      => ['type' => 'integer'],
                'ingredients'  => [
                    'type'  => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'name'     => ['type' => 'string'],
                            'quantity' => ['type' => 'string'],
                        ],
                        'required' => ['name', 'quantity'],
                    ],
                ],
                'instructions' => ['type' => 'array', 'items' => ['type' => 'string']],
            ],
            'required' => ['title', 'description', 'ingredients', 'instructions', 'cook_time', 'calories'],
        ];

        $prompt = $request->input('prompt')
            ?: ('Recipe using these ingredients: ' . implode(', ', (array) $request->input('ingredients', [])));

        $prompt = "You are CookBook AI. Generate ONE recipe matching: {$prompt}. "
                . "Be practical with common ingredients, ≤60 min cook time, 4–8 clear instruction steps. "
                . "Calories accurate for one portion. Output exactly ONE recipe.";

        $result = $gemini->generateStructured($prompt, $schema);
        return response()->json($result);
    }

    public function substitute(Request $request, GeminiService $gemini): JsonResponse
    {
        $request->validate([
            'ingredient' => 'required|string|max:120',
            'reason'     => 'nullable|string|max:200',
        ]);

        $schema = [
            'type' => 'object',
            'properties' => [
                'alternatives' => [
                    'type'  => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'name'   => ['type' => 'string'],
                            'reason' => ['type' => 'string'],
                        ],
                        'required' => ['name', 'reason'],
                    ],
                ],
            ],
            'required' => ['alternatives'],
        ];

        $reason = $request->input('reason') ?: 'cannot use it';
        $prompt = "Suggest exactly 3 alternatives for '{$request->input('ingredient')}' because: {$reason}. "
                . "Match the original's culinary role (binder, fat, sweetener, acid, etc.). "
                . "One sentence per alternative explaining why it works.";

        return response()->json($gemini->generateStructured($prompt, $schema));
    }

    public function mealPlan(Request $request, GeminiService $gemini): JsonResponse
    {
        $request->validate([
            'days'     => 'nullable|integer|between:1,14',
            'calories' => 'nullable|integer|between:1000,5000',
            'diet'     => 'nullable|string|max:50',
        ]);

        $schema = [
            'type' => 'object',
            'properties' => [
                'days' => [
                    'type'  => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'day'   => ['type' => 'integer'],
                            'meals' => [
                                'type' => 'object',
                                'properties' => [
                                    'breakfast' => $this->mealSchema(),
                                    'lunch'     => $this->mealSchema(),
                                    'dinner'    => $this->mealSchema(),
                                ],
                                'required' => ['breakfast', 'lunch', 'dinner'],
                            ],
                        ],
                        'required' => ['day', 'meals'],
                    ],
                ],
            ],
            'required' => ['days'],
        ];

        $days     = $request->input('days', 7);
        $calories = $request->input('calories', 2000);
        $diet     = $request->input('diet', 'balanced');

        $prompt = "Generate a {$days}-day meal plan. Target {$calories} calories/day. Diet: {$diet}. "
                . "Include breakfast, lunch, dinner for each day. No recipe repeats. Cuisine variety. "
                . "Each meal: a short title + estimated calories.";

        // Pro is heavily rate-limited on free tier — Flash handles multi-day plans fine
        return response()->json($gemini->generateStructured($prompt, $schema, 'gemini-2.5-flash'));
    }

    public function chat(Request $request, GroqService $groq): StreamedResponse
    {
        $request->validate(['message' => 'required|string|max:500']);

        $message = $request->input('message');

        return response()->stream(function () use ($groq, $message) {
            foreach ($groq->streamChat(
                $message,
                'You are CookBook AI, a friendly recipe assistant inside a doodle-style recipe app. '
                .'Reply in 2-3 conversational sentences. Suggest specific recipes by name when relevant. '
                .'Stay on cooking, recipes, meal planning, shopping.'
            ) as $chunk) {
                echo 'data: ' . json_encode(['delta' => $chunk]) . "\n\n";
                if (ob_get_level() > 0) @ob_flush();
                @flush();
            }
            echo "data: [DONE]\n\n";
        }, 200, [
            'Content-Type'      => 'text/event-stream',
            'Cache-Control'     => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    private function mealSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'title'    => ['type' => 'string'],
                'calories' => ['type' => 'integer'],
            ],
            'required' => ['title', 'calories'],
        ];
    }
}

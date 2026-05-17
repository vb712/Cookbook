<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    /**
     * Generate structured JSON output via Gemini.
     * Returns the parsed JSON array, or [] on failure.
     */
    public function generateStructured(string $prompt, array $schema, string $model = 'gemini-2.5-flash'): array
    {
        $key  = config('services.gemini.key');
        if (empty($key)) {
            Log::warning('GeminiService called with no API key configured.');
            return [];
        }

        $url = config('services.gemini.base') . "/models/{$model}:generateContent?key={$key}";

        try {
            $response = Http::timeout(60)->post($url, [
                'contents' => [[
                    'parts' => [['text' => $prompt]],
                ]],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'responseSchema'   => $schema,
                ],
            ]);

            if (!$response->successful()) {
                Log::warning('Gemini API non-200', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return [];
            }

            $text = $response->json('candidates.0.content.parts.0.text');
            if (!$text) {
                Log::warning('Gemini response missing text', ['body' => $response->json()]);
                return [];
            }

            $decoded = json_decode($text, true);
            return is_array($decoded) ? $decoded : [];
        } catch (\Throwable $e) {
            Log::error('Gemini call failed: ' . $e->getMessage());
            return [];
        }
    }
}

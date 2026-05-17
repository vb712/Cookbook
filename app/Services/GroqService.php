<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    /**
     * Stream a chat completion from Groq's OpenAI-compatible endpoint.
     * Yields content deltas as strings.
     */
    public function streamChat(string $message, string $system = ''): \Generator
    {
        $key = config('services.groq.key');
        if (empty($key)) {
            Log::warning('GroqService called with no API key.');
            yield 'AI chat is offline — no Groq API key configured.';
            return;
        }

        $messages = array_values(array_filter([
            $system ? ['role' => 'system', 'content' => $system] : null,
            ['role' => 'user', 'content' => $message],
        ]));

        try {
            $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $key,
                    'Accept'        => 'text/event-stream',
                ])
                ->withOptions(['stream' => true, 'timeout' => 60])
                ->post(config('services.groq.base') . '/chat/completions', [
                    'model'    => 'llama-3.3-70b-versatile',
                    'stream'   => true,
                    'messages' => $messages,
                ]);

            if (!$response->successful()) {
                Log::warning('Groq non-200', ['status' => $response->status(), 'body' => $response->body()]);
                yield 'Sorry, I had trouble reaching the kitchen brain. Try again?';
                return;
            }

            $body = $response->toPsrResponse()->getBody();
            $buf  = '';
            while (!$body->eof()) {
                $chunk = $body->read(1024);
                if ($chunk === '') break;
                $buf .= $chunk;
                while (($pos = strpos($buf, "\n")) !== false) {
                    $line = substr($buf, 0, $pos);
                    $buf  = substr($buf, $pos + 1);
                    if (!str_starts_with($line, 'data: ')) continue;
                    $json = trim(substr($line, 6));
                    if ($json === '[DONE]') return;
                    $decoded = json_decode($json, true);
                    $delta = $decoded['choices'][0]['delta']['content'] ?? '';
                    if ($delta !== '') yield $delta;
                }
            }
        } catch (\Throwable $e) {
            Log::error('Groq stream failed: ' . $e->getMessage());
            yield 'Hmm, the kitchen brain went quiet. Try again?';
        }
    }
}

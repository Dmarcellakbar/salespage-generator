<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GroqService
{
    private string $apiKey;
    private string $endpoint = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.groq.key');
    }

    public function generate(string $prompt): array
    {
        $response = Http::timeout(60)->withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type'  => 'application/json',
        ])->post($this->endpoint, [
            'model'       => 'llama-3.3-70b-versatile',
            'max_tokens'  => 2048,
            'temperature' => 0.8,
            'messages'    => [
                [
                    'role'    => 'system',
                    'content' => 'You are an expert copywriter and marketing specialist. Always respond with valid JSON only, no markdown, no explanation, no code blocks.',
                ],
                [
                    'role'    => 'user',
                    'content' => $prompt,
                ],
            ],
        ]);

        if ($response->failed()) {
            throw new \Exception('Groq API error: ' . $response->body());
        }

        $text = $response->json('choices.0.message.content');

        if (!$text) {
            throw new \Exception('Empty response from Groq');
        }

        $text    = preg_replace('/```json\s*/i', '', $text);
        $text    = preg_replace('/```\s*/i', '', $text);
        $text    = trim($text);
        $decoded = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Invalid JSON: ' . json_last_error_msg());
        }

        return $decoded;
    }
}
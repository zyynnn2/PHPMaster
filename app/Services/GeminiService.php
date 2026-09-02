<?php

namespace App\Services;

class GeminiService
{
    protected $gemini;

    public function __construct()
    {
        $this->gemini = \Gemini::client(
            config('services.gemini.api_key')
        );
    }

    public function generate(string $prompt): string
    {
        $response = $this->gemini
            ->generativeModel(
                model: 'gemini-3.5-flash-lite'
            )
            ->generateContent($prompt);

        return $response->text();
    }
}
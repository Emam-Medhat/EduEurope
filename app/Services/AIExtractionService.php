<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class AIExtractionService
{
    protected $client;
    protected $apiKey;
    protected $model;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = config('services.gemini.key');
        $this->model = config('services.gemini.model', 'gemini-1.5-pro');
    }

    /**
     * Extract structured university data from text using Gemini.
     *
     * @param string $text
     * @return array|null
     */
    public function extractUniversityData(string $text): ?array
    {
        if (!$this->apiKey) {
            Log::warning('AIExtractionService: GEMINI_API_KEY is not set.');
            return null;
        }

        $prompt = "Extract structured information from the following university webpage text. 
        Return ONLY a JSON object with these fields:
        {
            \"name_en\": \"Official Name in English\",
            \"type\": \"public/private/technical\",
            \"city\": \"City Name\",
            \"qs_ranking\": integer or null,
            \"tuition_min\": integer or null (yearly in EUR),
            \"tuition_max\": integer or null (yearly in EUR),
            \"admission_requirements\": [\"requirement 1\", \"requirement 2\"],
            \"description\": \"Short summary of the university\",
            \"programs\": [
                {
                    \"name\": \"Program Name\",
                    \"level\": \"BSc/MSc/PhD\",
                    \"language\": \"English/German/etc\",
                    \"category\": \"Engineering/IT/Medicine/Business/Arts\"
                }
            ]
        }
        
        Text:
        {$text}";

        try {
            $response = $this->client->post("https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}", [
                'json' => [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'response_mime_type' => 'application/json',
                    ]
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            $jsonResponse = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

            return $jsonResponse ? json_decode($jsonResponse, true) : null;
        } catch (GuzzleException $e) {
            Log::error('AIExtractionService: Failed to call Gemini API. Error: ' . $e->getMessage());
            return null;
        }
    }
}

<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class ScraperService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            ],
        ]);
    }

    /**
     * Fetch HTML content from a URL.
     *
     * @param string $url
     * @return string|null
     */
    public function fetchHtml(string $url): ?string
    {
        try {
            $response = $this->client->get($url);
            return (string) $response->getBody();
        } catch (GuzzleException $e) {
            Log::error("ScraperService: Failed to fetch URL {$url}. Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Strip HTML tags to get clean text for AI processing.
     *
     * @param string $html
     * @return string
     */
    public function cleanHtml(string $html): string
    {
        // Remove scripts and styles
        $html = preg_replace('/<(script|style)\b[^>]*>(.*?)<\/\1>/is', '', $html);
        
        // Strip tags
        $text = strip_tags($html);
        
        // Remove excessive whitespace
        $text = preg_replace('/\s+/', ' ', $text);
        
        return trim($text);
    }
}

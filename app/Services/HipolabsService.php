<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HipolabsService
{
    protected string $baseUrl = 'http://universities.hipolabs.com/search';

    /**
     * Search universities by country name.
     *
     * @param string $country Country name in English (e.g., "Germany", "United Kingdom")
     * @return array
     */
    public function searchByCountry(string $country): array
    {
        try {
            $response = Http::timeout(30)->get($this->baseUrl, [
                'country' => $country,
            ]);

            if ($response->successful()) {
                return $response->json() ?? [];
            }

            Log::error('Hipolabs API error', [
                'status'  => $response->status(),
                'country' => $country,
            ]);

            return [];
        } catch (\Exception $e) {
            Log::error('Hipolabs API exception: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Search universities by name and optionally country.
     */
    public function searchByName(string $name, ?string $country = null): array
    {
        try {
            $params = ['name' => $name];
            if ($country) {
                $params['country'] = $country;
            }

            $response = Http::timeout(30)->get($this->baseUrl, $params);

            if ($response->successful()) {
                return $response->json() ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Hipolabs API exception: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Map Hipolabs data to our University model fields.
     */
    public function mapToUniversity(array $data): array
    {
        $name = $data['name'] ?? 'Unknown';
        $domain = $data['domains'][0] ?? '';
        $webPage = $data['web_pages'][0] ?? '';

        return [
            'name_en'     => $name,
            'website_url' => $webPage ?: ($domain ? "https://{$domain}" : ''),
            'type'        => 'public', // Default, can be refined later
        ];
    }

    /**
     * Country name to ISO code mapping for common countries.
     */
    public static function countryMapping(): array
    {
        return [
            'Germany'        => 'DEU',
            'France'         => 'FRA',
            'United Kingdom' => 'GBR',
            'Netherlands'    => 'NLD',
            'Sweden'         => 'SWE',
            'Norway'         => 'NOR',
            'Denmark'        => 'DNK',
            'Switzerland'    => 'CHE',
            'Austria'        => 'AUT',
            'Italy'          => 'ITA',
            'Spain'          => 'ESP',
            'Portugal'       => 'PRT',
            'Poland'         => 'POL',
            'Hungary'        => 'HUN',
            'Czech Republic' => 'CZE',
            'Belgium'        => 'BEL',
            'Finland'        => 'FIN',
            'Ireland'        => 'IRL',
            'Turkey'         => 'TUR',
            'Canada'         => 'CAN',
            'Japan'          => 'JPN',
            'China'          => 'CHN',
            'South Korea'    => 'KOR',
            'Saudi Arabia'   => 'SAU',
            'United States'  => 'USA',
        ];
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CollegeScorecardService
{
    protected string $baseUrl = 'https://api.data.gov/ed/collegescorecard/v1/schools';
    protected string $apiKey;
    protected int $perPage = 100;

    /**
     * Fields to fetch from the API.
     * Full reference: https://collegescorecard.ed.gov/data/documentation/
     */
    protected array $fields = [
        'id',
        'school.name',
        'school.city',
        'school.state',
        'school.school_url',
        'school.ownership',           // 1=Public, 2=Private nonprofit, 3=Private for-profit
        'school.locale',
        'school.carnegie_basic',
        'school.institutional_characteristics.level',
        'latest.cost.tuition.in_state',
        'latest.cost.tuition.out_of_state',
        'latest.admissions.admission_rate.overall',
        'latest.student.size',
        'latest.academics.program_percentage.computer',
        'latest.academics.program_percentage.engineering',
        'latest.academics.program_percentage.biological',
        'latest.academics.program_percentage.mathematics',
        'latest.academics.program_percentage.physical_science',
        'latest.academics.program_percentage.social_science',
        'latest.academics.program_percentage.business_marketing',
        'latest.academics.program_percentage.health',
        'latest.academics.program_percentage.legal',
        'latest.academics.program_percentage.english',
        'latest.academics.program_percentage.humanities',
    ];

    public function __construct()
    {
        $this->apiKey = config('services.scorecard.api_key', 'DEMO_KEY');
    }

    /**
     * Fetch universities from College Scorecard API.
     *
     * @param int $page Page number (0-indexed)
     * @param array $filters Additional query filters
     * @return array{metadata: array, results: array}
     */
    public function fetchUniversities(int $page = 0, array $filters = []): array
    {
        $query = array_merge([
            'api_key'  => $this->apiKey,
            'fields'   => implode(',', $this->fields),
            'per_page' => $this->perPage,
            'page'     => $page,
        ], $filters);

        try {
            $response = Http::withoutVerifying()->timeout(30)->get($this->baseUrl, $query);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('College Scorecard API error', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return ['metadata' => ['total' => 0], 'results' => []];
        } catch (\Exception $e) {
            Log::error('College Scorecard API exception: ' . $e->getMessage());
            return ['metadata' => ['total' => 0], 'results' => []];
        }
    }

    /**
     * Fetch top research universities (Carnegie Basic = 15).
     */
    public function fetchResearchUniversities(int $page = 0): array
    {
        return $this->fetchUniversities($page, [
            'school.carnegie_basic' => 15,
            'sort' => 'latest.admissions.admission_rate.overall:asc',
        ]);
    }

    /**
     * Fetch all universities (4-year degree-granting).
     */
    public function fetchAllUniversities(int $page = 0): array
    {
        return $this->fetchUniversities($page, [
            'school.institutional_characteristics.level' => 1, // 4-year
            'school.ownership__range' => '1..2', // Public or Private nonprofit
        ]);
    }

    /**
     * Map API response to our University model fields.
     */
    public function mapToUniversity(array $data): array
    {
        $ownership = $data['school.ownership'] ?? null;
        $type = match ($ownership) {
            1 => 'public',
            2 => 'private',
            3 => 'private',
            default => 'public',
        };

        $tuitionIn  = $data['latest.cost.tuition.in_state'] ?? null;
        $tuitionOut = $data['latest.cost.tuition.out_of_state'] ?? null;
        $admRate    = $data['latest.admissions.admission_rate.overall'] ?? null;

        return [
            'scorecard_id'    => $data['id'] ?? null,
            'name_en'         => $data['school.name'] ?? 'Unknown',
            'city'            => $data['school.city'] ?? '',
            'state_province'  => $data['school.state'] ?? null,
            'type'            => $type,
            'website_url'     => $this->normalizeUrl($data['school.school_url'] ?? ''),
            'tuition_min'     => $tuitionIn,
            'tuition_max'     => $tuitionOut ?? $tuitionIn,
            'student_count'   => $data['latest.student.size'] ?? null,
            'acceptance_rate' => $admRate ? round($admRate * 100, 2) : null,
        ];
    }

    /**
     * Extract major programs from the API data.
     */
    public function extractPrograms(array $data): array
    {
        $programMap = [
            'latest.academics.program_percentage.computer'         => ['Computer Science', 'علوم الحاسب'],
            'latest.academics.program_percentage.engineering'      => ['Engineering', 'الهندسة'],
            'latest.academics.program_percentage.biological'       => ['Biological Sciences', 'العلوم البيولوجية'],
            'latest.academics.program_percentage.mathematics'      => ['Mathematics & Statistics', 'الرياضيات والإحصاء'],
            'latest.academics.program_percentage.physical_science'  => ['Physical Sciences', 'العلوم الفيزيائية'],
            'latest.academics.program_percentage.social_science'    => ['Social Sciences', 'العلوم الاجتماعية'],
            'latest.academics.program_percentage.business_marketing' => ['Business & Marketing', 'إدارة الأعمال والتسويق'],
            'latest.academics.program_percentage.health'            => ['Health Sciences', 'العلوم الصحية'],
            'latest.academics.program_percentage.legal'             => ['Law & Legal Studies', 'القانون'],
            'latest.academics.program_percentage.english'           => ['English & Literature', 'اللغة الإنجليزية والأدب'],
            'latest.academics.program_percentage.humanities'        => ['Humanities', 'العلوم الإنسانية'],
        ];

        $programs = [];
        foreach ($programMap as $field => [$nameEn, $nameAr]) {
            $percentage = $data[$field] ?? 0;
            if ($percentage > 0.01) { // Only include programs with >1% enrollment
                $programs[] = [
                    'name_en'    => $nameEn,
                    'name_ar'    => $nameAr,
                    'percentage' => round($percentage * 100, 1),
                ];
            }
        }

        // Sort by percentage descending
        usort($programs, fn($a, $b) => $b['percentage'] <=> $a['percentage']);

        return $programs;
    }

    /**
     * Normalize a website URL.
     */
    protected function normalizeUrl(string $url): string
    {
        $url = trim($url);
        if (empty($url)) return '';

        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            $url = 'https://' . $url;
        }

        return rtrim($url, '/');
    }
}

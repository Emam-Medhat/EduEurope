<?php

namespace App\Jobs;

use App\Models\University;
use App\Models\Program;
use App\Models\ProgramCategory;
use App\Services\ScraperService;
use App\Services\AIExtractionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ExtractUniversityDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $university;
    protected $url;

    /**
     * Create a new job instance.
     */
    public function __construct(University $university, string $url)
    {
        $this->university = $university;
        $this->url = $url;
    }

    /**
     * Execute the job.
     */
    public function handle(ScraperService $scraper, AIExtractionService $ai): void
    {
        Log::info("ExtractUniversityDataJob: Starting for {$this->university->name_en} using URL {$this->url}");

        $html = $scraper->fetchHtml($this->url);
        if (!$html) {
            return;
        }

        $cleanText = $scraper->cleanHtml($html);
        $data = $ai->extractUniversityData($cleanText);

        if (!$data) {
            Log::warning("ExtractUniversityDataJob: AI failed to extract data for {$this->university->name_en}");
            return;
        }

        // Update University
        $this->university->update([
            'type' => $data['type'] ?? $this->university->type,
            'tuition_min' => $data['tuition_min'] ?? $this->university->tuition_min,
            'tuition_max' => $data['tuition_max'] ?? $this->university->tuition_max,
            'admission_requirements' => $data['admission_requirements'] ?? $this->university->admission_requirements,
            'description' => $data['description'] ?? $this->university->description,
            'source_url' => $this->url,
            'last_verified_at' => now(),
            'status' => 'published', // Or 'draft' for review
        ]);

        // Handle Programs
        if (isset($data['programs']) && is_array($data['programs'])) {
            foreach ($data['programs'] as $programData) {
                $category = null;
                if (isset($programData['category'])) {
                    $category = ProgramCategory::where('name_en', 'LIKE', "%{$programData['category']}%")->first();
                }

                Program::updateOrCreate(
                    [
                        'university_id' => $this->university->id,
                        'name_en' => $programData['name'],
                    ],
                    [
                        'level' => $programData['level'] ?? 'BSc',
                        'language' => $programData['language'] ?? 'English',
                        'category_id' => $category ? $category->id : null,
                    ]
                );
            }
        }

        Log::info("ExtractUniversityDataJob: Successfully processed {$this->university->name_en}");
    }
}

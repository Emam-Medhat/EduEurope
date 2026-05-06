<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Models\Program;
use App\Models\University;
use App\Services\CollegeScorecardService;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportUSUniversities extends Command
{
    protected $signature = 'import:us-universities 
                            {--pages=5 : Number of pages to fetch (100 universities per page)}
                            {--type=all : Type of universities: all, research}
                            {--update-only : Only update existing universities, do not create new ones}';

    protected $description = 'Import US universities from the College Scorecard API (US Dept. of Education)';

    protected CollegeScorecardService $service;
    protected int $created = 0;
    protected int $updated = 0;
    protected int $skipped = 0;
    protected int $programsCreated = 0;

    public function handle(): int
    {
        $this->service = new CollegeScorecardService();
        $pages = (int) $this->option('pages');
        $type = $this->option('type');
        $updateOnly = $this->option('update-only');

        // Ensure USA country exists
        $usaCountry = Country::firstOrCreate(
            ['code' => 'USA'],
            [
                'name_en'     => 'United States',
                'name_ar'     => 'الولايات المتحدة',
                'slug'        => 'united-states',
                'region'      => 'North America',
                'tuition_currency' => 'USD',
                'is_active'   => true,
                'is_featured' => true,
            ]
        );

        $this->info("🎓 Starting US Universities Import...");
        $this->info("   Type: {$type} | Pages: {$pages} | Update Only: " . ($updateOnly ? 'Yes' : 'No'));
        $this->newLine();

        $bar = $this->output->createProgressBar($pages);
        $bar->setFormat(' %current%/%max% pages [%bar%] %percent:3s%% — %message%');
        $bar->setMessage('Starting...');

        for ($page = 0; $page < $pages; $page++) {
            $bar->setMessage("Fetching page " . ($page + 1) . "...");

            $response = $type === 'research'
                ? $this->service->fetchResearchUniversities($page)
                : $this->service->fetchAllUniversities($page);

            $results = $response['results'] ?? [];
            $total = $response['metadata']['total'] ?? 0;

            if (empty($results)) {
                $bar->setMessage("No more results at page " . ($page + 1));
                break;
            }

            // Update total pages if needed
            $maxPages = ceil($total / 100);
            if ($page === 0) {
                $this->newLine();
                $this->info("   📊 Total available: {$total} universities ({$maxPages} pages)");
            }

            foreach ($results as $data) {
                $this->processUniversity($data, $usaCountry, $updateOnly);
            }

            $bar->advance();

            // Rate limiting: respect API limits
            if ($page < $pages - 1) {
                usleep(200000); // 200ms delay between requests
            }
        }

        $bar->finish();
        $this->newLine(2);

        $this->displaySummary();

        return self::SUCCESS;
    }

    protected function processUniversity(array $data, Country $country, bool $updateOnly): void
    {
        $mapped = $this->service->mapToUniversity($data);
        $scorecardId = $mapped['scorecard_id'];

        if (!$scorecardId || empty($mapped['name_en'])) {
            $this->skipped++;
            return;
        }

        // Check if university already exists
        $existing = University::where('scorecard_id', $scorecardId)->first();

        if ($updateOnly && !$existing) {
            $this->skipped++;
            return;
        }

        $slug = Str::slug($mapped['name_en']);

        // Build tuition range string
        $tuitionRange = null;
        if ($mapped['tuition_min'] && $mapped['tuition_max']) {
            if ($mapped['tuition_min'] === $mapped['tuition_max']) {
                $tuitionRange = '$' . number_format($mapped['tuition_min']) . '/year';
            } else {
                $tuitionRange = '$' . number_format($mapped['tuition_min']) . ' - $' . number_format($mapped['tuition_max']) . '/year';
            }
        }

        $universityData = [
            'country_id'      => $country->id,
            'name_en'         => $mapped['name_en'],
            'slug'            => $slug,
            'city'            => $mapped['city'],
            'state_province'  => $mapped['state_province'],
            'type'            => $mapped['type'],
            'website_url'     => $mapped['website_url'],
            'tuition_min'     => $mapped['tuition_min'],
            'tuition_max'     => $mapped['tuition_max'],
            'tuition_range'   => $tuitionRange,
            'student_count'   => $mapped['student_count'],
            'acceptance_rate' => $mapped['acceptance_rate'],
            'status'          => 'published',
            'is_active'       => true,
            'is_verified'     => true,
        ];

        if ($existing) {
            $existing->update($universityData);
            $this->updated++;
            $university = $existing;
        } else {
            // Ensure unique slug
            $originalSlug = $slug;
            $counter = 1;
            while (University::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            $universityData['slug'] = $slug;

            $university = University::create($universityData);
            $this->created++;
        }

        // Import programs
        $this->importPrograms($data, $university);
    }

    protected function importPrograms(array $data, University $university): void
    {
        $programs = $this->service->extractPrograms($data);

        foreach ($programs as $program) {
            $exists = Program::where('university_id', $university->id)
                ->where('name_en', $program['name_en'])
                ->exists();

            if (!$exists) {
                Program::create([
                    'university_id' => $university->id,
                    'name_en'       => $program['name_en'],
                    'name_ar'       => $program['name_ar'],
                    'level'         => 'BSc', // Default, could be refined
                    'language'      => 'English',
                    'duration'      => '4 Years',
                ]);
                $this->programsCreated++;
            }
        }
    }

    protected function displaySummary(): void
    {
        $this->info("═══════════════════════════════════════");
        $this->info("  📊 Import Summary");
        $this->info("═══════════════════════════════════════");
        $this->info("  ✅ Created:  {$this->created} universities");
        $this->info("  🔄 Updated:  {$this->updated} universities");
        $this->info("  ⏭️  Skipped:  {$this->skipped} universities");
        $this->info("  📚 Programs: {$this->programsCreated} programs added");
        $this->info("═══════════════════════════════════════");
        $this->info("  🏛️  Total in DB: " . University::count() . " universities");
        $this->info("═══════════════════════════════════════");
    }
}

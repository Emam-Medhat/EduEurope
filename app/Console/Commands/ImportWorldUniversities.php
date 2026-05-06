<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Models\University;
use App\Services\HipolabsService;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportWorldUniversities extends Command
{
    protected $signature = 'import:world-universities 
                            {--country= : Specific country name (e.g., "Germany")}
                            {--all-eu : Import all European countries}
                            {--all : Import all available countries}';

    protected $description = 'Import worldwide universities from Hipolabs API';

    protected HipolabsService $service;
    protected int $created = 0;
    protected int $updated = 0;
    protected int $skipped = 0;

    /**
     * European countries to import when --all-eu is used.
     */
    protected array $euCountries = [
        'Germany', 'France', 'United Kingdom', 'Netherlands', 'Sweden',
        'Norway', 'Denmark', 'Switzerland', 'Austria', 'Italy',
        'Spain', 'Portugal', 'Poland', 'Hungary', 'Czech Republic',
        'Belgium', 'Finland', 'Ireland',
    ];

    /**
     * All major countries to import when --all is used.
     */
    protected array $allCountries = [
        'Germany', 'France', 'United Kingdom', 'Netherlands', 'Sweden',
        'Norway', 'Denmark', 'Switzerland', 'Austria', 'Italy',
        'Spain', 'Portugal', 'Poland', 'Hungary', 'Czech Republic',
        'Belgium', 'Finland', 'Ireland', 'Turkey',
        'Canada', 'Japan', 'China', 'South Korea', 'Saudi Arabia',
    ];

    public function handle(): int
    {
        $this->service = new HipolabsService();
        $countryMapping = HipolabsService::countryMapping();

        // Determine which countries to import
        $countries = $this->resolveCountries();

        if (empty($countries)) {
            $this->error('❌ Please specify --country="Country Name", --all-eu, or --all');
            return self::FAILURE;
        }

        $this->info("🌍 Starting World Universities Import...");
        $this->info("   Countries: " . count($countries));
        $this->newLine();

        foreach ($countries as $countryName) {
            $this->info("📍 Importing: {$countryName}...");

            $countryCode = $countryMapping[$countryName] ?? strtoupper(substr($countryName, 0, 3));

            // Ensure country exists in DB
            $country = Country::firstOrCreate(
                ['code' => $countryCode],
                [
                    'name_en'     => $countryName,
                    'slug'        => Str::slug($countryName),
                    'region'      => $this->getRegion($countryName),
                    'tuition_currency' => $this->getCurrency($countryName),
                    'is_active'   => true,
                    'is_featured' => false,
                ]
            );

            // Fetch universities from Hipolabs
            $universities = $this->service->searchByCountry($countryName);
            $count = count($universities);

            if ($count === 0) {
                $this->warn("   ⚠️  No universities found for {$countryName}");
                continue;
            }

            $bar = $this->output->createProgressBar($count);
            $bar->setFormat('   [%bar%] %current%/%max% — %message%');
            $bar->setMessage('Processing...');

            foreach ($universities as $uni) {
                $this->processUniversity($uni, $country);
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->info("   ✅ {$countryName}: {$count} universities processed");
            $this->newLine();

            // Rate limiting
            usleep(500000); // 500ms between countries
        }

        $this->displaySummary();

        return self::SUCCESS;
    }

    protected function resolveCountries(): array
    {
        if ($this->option('all')) {
            return $this->allCountries;
        }

        if ($this->option('all-eu')) {
            return $this->euCountries;
        }

        $country = $this->option('country');
        return $country ? [$country] : [];
    }

    protected function processUniversity(array $data, Country $country): void
    {
        $mapped = $this->service->mapToUniversity($data);
        $name = $mapped['name_en'];

        if (empty($name) || $name === 'Unknown') {
            $this->skipped++;
            return;
        }

        // Skip non-universities (community colleges, etc.) based on name patterns
        $skipPatterns = ['Community College', 'Beauty School', 'Barber', 'Cosmetology'];
        foreach ($skipPatterns as $pattern) {
            if (stripos($name, $pattern) !== false) {
                $this->skipped++;
                return;
            }
        }

        $slug = Str::slug($name);

        // Check if university already exists (by name or slug)
        $existing = University::where('slug', $slug)
            ->orWhere('name_en', $name)
            ->first();

        if ($existing) {
            // Update website if missing
            if (empty($existing->website_url) && !empty($mapped['website_url'])) {
                $existing->update(['website_url' => $mapped['website_url']]);
                $this->updated++;
            } else {
                $this->skipped++;
            }
            return;
        }

        // Ensure unique slug
        $originalSlug = $slug;
        $counter = 1;
        while (University::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        University::create([
            'country_id'   => $country->id,
            'name_en'      => $name,
            'slug'         => $slug,
            'city'         => '', // Hipolabs doesn't provide city
            'type'         => $mapped['type'],
            'website_url'  => $mapped['website_url'],
            'status'       => 'published',
            'is_active'    => true,
            'is_verified'  => false, // Not verified from this source
        ]);

        $this->created++;
    }

    protected function getRegion(string $country): string
    {
        $euCountries = ['Germany', 'France', 'United Kingdom', 'Netherlands', 'Sweden', 'Norway',
            'Denmark', 'Switzerland', 'Austria', 'Italy', 'Spain', 'Portugal', 'Poland',
            'Hungary', 'Czech Republic', 'Belgium', 'Finland', 'Ireland'];

        if (in_array($country, $euCountries)) return 'Europe';
        if (in_array($country, ['Japan', 'China', 'South Korea', 'Saudi Arabia'])) return 'Asia';
        if ($country === 'Canada') return 'North America';
        if ($country === 'Turkey') return 'Europe/Asia';

        return 'Other';
    }

    protected function getCurrency(string $country): string
    {
        return match ($country) {
            'United Kingdom' => 'GBP',
            'Switzerland' => 'CHF',
            'Sweden' => 'SEK',
            'Norway' => 'NOK',
            'Denmark' => 'DKK',
            'Poland' => 'PLN',
            'Hungary' => 'HUF',
            'Czech Republic' => 'CZK',
            'Turkey' => 'TRY',
            'Japan' => 'JPY',
            'China' => 'CNY',
            'South Korea' => 'KRW',
            'Saudi Arabia' => 'SAR',
            'Canada' => 'CAD',
            'United States' => 'USD',
            default => 'EUR',
        };
    }

    protected function displaySummary(): void
    {
        $this->newLine();
        $this->info("═══════════════════════════════════════");
        $this->info("  🌍 World Import Summary");
        $this->info("═══════════════════════════════════════");
        $this->info("  ✅ Created:  {$this->created} universities");
        $this->info("  🔄 Updated:  {$this->updated} universities");
        $this->info("  ⏭️  Skipped:  {$this->skipped} entries");
        $this->info("═══════════════════════════════════════");
        $this->info("  🏛️  Total in DB: " . University::count() . " universities");
        $this->info("═══════════════════════════════════════");
    }
}

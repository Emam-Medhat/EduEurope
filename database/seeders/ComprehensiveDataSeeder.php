<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Degree;
use App\Models\Program;
use App\Models\University;
use App\Models\Scholarship;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ComprehensiveDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Degrees
        $this->seedDegrees();

        // 2. Seed Programs
        $this->seedPrograms();

        // 3. Seed Countries
        $this->seedCountries();

        // Load collected data
        $dataPath = base_path('collected_data.json');
        if (!File::exists($dataPath)) {
            $this->command->error("collected_data.json not found! Please run 'php collect_data.php' first.");
            return;
        }

        $data = json_decode(File::get($dataPath), true);

        // 4. Seed Universities
        $this->seedUniversities($data['universities'] ?? []);

        // 5. Seed Scholarships
        $this->seedScholarships($data['scholarships'] ?? []);
    }

    private function seedDegrees()
    {
        $degrees = [
            ['name' => 'Bachelor', 'name_ar' => 'بكالوريوس', 'level' => 1],
            ['name' => 'Master', 'name_ar' => 'ماجستير', 'level' => 2],
            ['name' => 'PhD', 'name_ar' => 'دكتوراه', 'level' => 3],
            ['name' => 'Diploma', 'name_ar' => 'دبلوم', 'level' => 4],
            ['name' => 'Postdoc', 'name_ar' => 'ما بعد الدكتوراه', 'level' => 5],
        ];

        foreach ($degrees as $degree) {
            Degree::updateOrCreate(
                ['name' => $degree['name']],
                [
                    'name_ar' => $degree['name_ar'],
                    'slug' => Str::slug($degree['name']),
                    'level' => $degree['level']
                ]
            );
        }
    }

    private function seedPrograms()
    {
        $programs = [
            ['name_en' => 'Computer Science', 'name_ar' => 'علوم الحاسوب', 'level' => 'MSc'],
            ['name_en' => 'Engineering', 'name_ar' => 'الهندسة', 'level' => 'MSc'],
            ['name_en' => 'Business Administration', 'name_ar' => 'إدارة الأعمال', 'level' => 'MSc'],
            ['name_en' => 'Medicine', 'name_ar' => 'الطب', 'level' => 'MSc'],
            ['name_en' => 'Law', 'name_ar' => 'القانون', 'level' => 'MSc'],
            ['name_en' => 'Economics', 'name_ar' => 'الاقتصاد', 'level' => 'MSc'],
            ['name_en' => 'Physics', 'name_ar' => 'الفيزياء', 'level' => 'MSc'],
            ['name_en' => 'Chemistry', 'name_ar' => 'الكيمياء', 'level' => 'MSc'],
            ['name_en' => 'Biology', 'name_ar' => 'الأحياء', 'level' => 'MSc'],
            ['name_en' => 'Mathematics', 'name_ar' => 'الرياضيات', 'level' => 'MSc'],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(
                ['name_en' => $program['name_en']],
                [
                    'name_ar' => $program['name_ar'],
                    'level' => $program['level'],
                    'language' => 'English',
                    'duration' => '2-4 years'
                ]
            );
        }
    }

    private function seedCountries()
    {
        $countries = [
            'Albania' => ['code' => 'AL', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'ألبانيا'],
            'Andorra' => ['code' => 'AD', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'أندورا'],
            'Austria' => ['code' => 'AT', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'النمسا'],
            'Belarus' => ['code' => 'BY', 'region' => 'europe', 'currency' => 'USD', 'name_ar' => 'بيلاروسيا'],
            'Belgium' => ['code' => 'BE', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'بلجيكا'],
            'Bosnia and Herzegovina' => ['code' => 'BA', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'البوسنة والهرسك'],
            'Bulgaria' => ['code' => 'BG', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'بلغاريا'],
            'Croatia' => ['code' => 'HR', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'كرواتيا'],
            'Cyprus' => ['code' => 'CY', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'قبرص'],
            'Czech Republic' => ['code' => 'CZ', 'region' => 'europe', 'currency' => 'CZK', 'name_ar' => 'جمهورية التشيك'],
            'Denmark' => ['code' => 'DK', 'region' => 'europe', 'currency' => 'DKK', 'name_ar' => 'الدنمارك'],
            'Estonia' => ['code' => 'EE', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'إستونيا'],
            'Finland' => ['code' => 'FI', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'فنلندا'],
            'France' => ['code' => 'FR', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'فرنسا'],
            'Germany' => ['code' => 'DE', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'ألمانيا'],
            'Greece' => ['code' => 'GR', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'اليونان'],
            'Hungary' => ['code' => 'HU', 'region' => 'europe', 'currency' => 'HUF', 'name_ar' => 'المجر'],
            'Iceland' => ['code' => 'IS', 'region' => 'europe', 'currency' => 'ISK', 'name_ar' => 'أيسلندا'],
            'Ireland' => ['code' => 'IE', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'أيرلندا'],
            'Italy' => ['code' => 'IT', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'إيطاليا'],
            'Latvia' => ['code' => 'LV', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'لاتفيا'],
            'Lithuania' => ['code' => 'LT', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'ليتوانيا'],
            'Luxembourg' => ['code' => 'LU', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'لوكسمبورغ'],
            'Malta' => ['code' => 'MT', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'مالطا'],
            'Moldova' => ['code' => 'MD', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'مولدوفا'],
            'Monaco' => ['code' => 'MC', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'موناكو'],
            'Montenegro' => ['code' => 'ME', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'الجبل الأسود'],
            'Netherlands' => ['code' => 'NL', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'هولندا'],
            'North Macedonia' => ['code' => 'MK', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'مقدونيا الشمالية'],
            'Norway' => ['code' => 'NO', 'region' => 'europe', 'currency' => 'NOK', 'name_ar' => 'النرويج'],
            'Poland' => ['code' => 'PL', 'region' => 'europe', 'currency' => 'PLN', 'name_ar' => 'بولندا'],
            'Portugal' => ['code' => 'PT', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'البرتغال'],
            'Romania' => ['code' => 'RO', 'region' => 'europe', 'currency' => 'RON', 'name_ar' => 'رومانيا'],
            'San Marino' => ['code' => 'SM', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'سان مارينو'],
            'Serbia' => ['code' => 'RS', 'region' => 'europe', 'currency' => 'RSD', 'name_ar' => 'صربيا'],
            'Slovakia' => ['code' => 'SK', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'سلوفاكيا'],
            'Slovenia' => ['code' => 'SI', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'سلوفينيا'],
            'Spain' => ['code' => 'ES', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'إسبانيا'],
            'Sweden' => ['code' => 'SE', 'region' => 'europe', 'currency' => 'SEK', 'name_ar' => 'السويد'],
            'Switzerland' => ['code' => 'CH', 'region' => 'europe', 'currency' => 'CHF', 'name_ar' => 'سويسرا'],
            'Ukraine' => ['code' => 'UA', 'region' => 'europe', 'currency' => 'UAH', 'name_ar' => 'أوكرانيا'],
            'United Kingdom' => ['code' => 'GB', 'region' => 'europe', 'currency' => 'GBP', 'name_ar' => 'المملكة المتحدة'],
            'Vatican City' => ['code' => 'VA', 'region' => 'europe', 'currency' => 'EUR', 'name_ar' => 'الفاتيكان'],
            'United States' => ['code' => 'US', 'region' => 'america', 'currency' => 'USD', 'name_ar' => 'الولايات المتحدة'],
            'Japan' => ['code' => 'JP', 'region' => 'asia', 'currency' => 'JPY', 'name_ar' => 'اليابان'],
            'South Korea' => ['code' => 'KR', 'region' => 'asia', 'currency' => 'KRW', 'name_ar' => 'كوريا الجنوبية'],
            'China' => ['code' => 'CN', 'region' => 'asia', 'currency' => 'CNY', 'name_ar' => 'الصين'],
            'Turkey' => ['code' => 'TR', 'region' => 'asia', 'currency' => 'TRY', 'name_ar' => 'تركيا'],
            'United Arab Emirates' => ['code' => 'AE', 'region' => 'asia', 'currency' => 'AED', 'name_ar' => 'الإمارات'],
            'Saudi Arabia' => ['code' => 'SA', 'region' => 'asia', 'currency' => 'SAR', 'name_ar' => 'السعودية'],
            'Kazakhstan' => ['code' => 'KZ', 'region' => 'asia', 'currency' => 'KZT', 'name_ar' => 'كازاخستان'],
            'Azerbaijan' => ['code' => 'AZ', 'region' => 'asia', 'currency' => 'AZN', 'name_ar' => 'أذربيجان'],
            'Georgia' => ['code' => 'GE', 'region' => 'asia', 'currency' => 'GEL', 'name_ar' => 'جورجيا'],
            'Armenia' => ['code' => 'AM', 'region' => 'asia', 'currency' => 'AMD', 'name_ar' => 'أرمينيا'],
        ];

        foreach ($countries as $name => $data) {
            $code = strtolower($data['code']);
            Country::updateOrCreate(
                ['name_en' => $name],
                [
                    'name_ar' => $data['name_ar'],
                    'slug' => Str::slug($name),
                    'code' => $data['code'],
                    'region' => $data['region'],
                    'tuition_currency' => $data['currency'],
                    'flag_url' => "https://flagcdn.com/w320/{$code}.png",
                    'is_active' => true,
                    'is_featured' => true
                ]
            );
        }
    }

    private function seedUniversities(array $universities)
    {
        $countryMap = Country::pluck('id', 'name_en')->toArray();
        $this->command->info("Seeding " . count($universities) . " universities...");

        foreach ($universities as $uni) {
            $countryName = $uni['country'];
            $countryId = $countryMap[$countryName] ?? null;

            if (!$countryId) {
                // Try fuzzy match or normalize
                $normalized = str_replace(['🇬🇧', '🇺🇸', '🇩🇪', '🇫🇷', '🇯🇵', '🇰🇷', '🇹🇷', '🇦🇿', '🇬🇪', '🇦🇲', '🇰🇿'], '', $countryName);
                $normalized = trim($normalized);
                $countryId = $countryMap[$normalized] ?? null;
            }

            if (!$countryId) continue;

            $slug = Str::slug($uni['name']);

            University::updateOrCreate(
                ['slug' => $slug],
                [
                    'name_en' => $uni['name'],
                    'country_id' => $countryId,
                    'name_ar' => $uni['name'],
                    'city' => $uni['city'],
                    'type' => strtolower($uni['type']),
                    'tuition_in_state' => $uni['tuition_in'],
                    'tuition_out_state' => $uni['tuition_out'],
                    'website_url' => $uni['url'],
                    'description' => $uni['majors'] . ($uni['scholarships'] ? "\n\nScholarships: " . $uni['scholarships'] : ''),
                    'description_ar' => $uni['majors'] . ($uni['scholarships'] ? "\n\nScholarships: " . $uni['scholarships'] : ''),
                    'is_verified' => true,
                    'is_featured' => true,
                    'is_active' => true,
                    'status' => 'published'
                ]
            );
        }
    }

    private function seedScholarships(array $scholarships)
    {
        $countryMap = Country::pluck('id', 'name_en')->toArray();
        $degreeId = Degree::where('name', 'Master')->first()?->id;
        $programId = Program::where('name_en', 'Business Administration')->first()?->id;

        $this->command->info("Seeding " . count($scholarships) . " scholarships...");

        foreach ($scholarships as $s) {
            $countryName = $s['country'];
            $countryId = $countryMap[$countryName] ?? null;

            if (!$countryId) {
                // Try fuzzy match
                foreach ($countryMap as $name => $id) {
                    if (stripos($countryName, $name) !== false || stripos($name, $countryName) !== false) {
                        $countryId = $id;
                        break;
                    }
                }
            }

            if (!$countryId) $countryId = $countryMap['United Kingdom'] ?? 1;

            Scholarship::updateOrCreate(
                ['title' => $s['name']],
                [
                    'country_id' => $countryId,
                    'degree_id' => $degreeId,
                    'program_id' => $programId,
                    'title_ar' => $s['name'],
                    'slug' => Str::slug($s['name']),
                    'provider_name' => explode(' ', $s['name'])[0],
                    'provider_type' => 'government',
                    'funding_type' => (stripos($s['coverage'], 'Full') !== false) ? 'full' : 'partial',
                    'covers_tuition' => true,
                    'covers_living' => stripos($s['description'], 'living') !== false || stripos($s['description'], 'accommodation') !== false,
                    'covers_airfare' => stripos($s['description'], 'travel') !== false || stripos($s['description'], 'flights') !== false,
                    'description' => $s['description'],
                    'description_ar' => $s['description'],
                    'application_link' => $s['url'],
                    'status' => 'published',
                    'is_verified' => true,
                    'is_featured' => true
                ]
            );
        }
    }
}

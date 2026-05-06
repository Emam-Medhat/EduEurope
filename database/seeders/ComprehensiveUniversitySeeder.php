<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\Country;
use Illuminate\Support\Str;

class ComprehensiveUniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get Germany country
        $germany = Country::where('code', 'DE')->first();
        if (!$germany) {
            $this->command->error('Germany country not found. Please run CountrySeeder first.');
            return;
        }

        // Read CSV file
        $csvFile = database_path('../comprehensive_german_universities.csv');
        if (!file_exists($csvFile)) {
            $this->command->error('CSV file not found: ' . $csvFile);
            return;
        }

        $csvData = array_map('str_getcsv', file($csvFile));
        $headers = array_shift($csvData); // Remove header row

        $universities = [];
        foreach ($csvData as $row) {
            if (count($row) >= 10) {
                $universities[] = [
                    'name_en' => $row[4], // name
                    'name_ar' => $this->translateToArabic($row[4]), // translate name
                    'slug' => Str::slug($row[4]),
                    'city' => $row[0], // city
                    'country_id' => $germany->id,
                    'type' => $this->mapType($row[9]), // type
                    'website_url' => $row[9], // website
                    'founded_year' => is_numeric($row[3]) ? (int)$row[3] : null,
                    'student_count' => is_numeric($row[8]) ? (int)$row[8] : null,
                    'is_active' => true,
                    'is_verified' => true,
                    'is_featured' => false,
                    'status' => 'published',
                    'views_count' => 0,
                    'saves_count' => 0,
                    'description' => $this->generateDescription($row[4], $row[0]),
                    'description_ar' => $this->generateArabicDescription($row[4], $row[0]),
                ];
            }
        }

        // Insert one by one to handle duplicates and generate unique slugs
        $insertedCount = 0;
        foreach ($universities as $uniData) {
            // Ensure unique slug
            $originalSlug = $uniData['slug'];
            $counter = 1;
            while (University::where('slug', $uniData['slug'])->exists()) {
                $uniData['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
            
            try {
                University::create($uniData);
                $insertedCount++;
            } catch (\Exception $e) {
                $this->command->error("Failed to insert: " . $uniData['name_en'] . " - " . $e->getMessage());
            }
        }

        $this->command->info('Successfully seeded ' . $insertedCount . ' German universities!');
    }

    private function translateToArabic($englishName)
    {
        // Basic translations for common university names
        $translations = [
            'Technical University' => 'جامعة تقنية',
            'University of' => 'جامعة',
            'Technical' => 'تقنية',
            'Munich' => 'ميونيخ',
            'Berlin' => 'برلين',
            'Hamburg' => 'هامبورغ',
            'Frankfurt' => 'فرانكفورت',
            'Cologne' => 'كولونيا',
            'Stuttgart' => 'شتوتغارت',
            'Dresden' => 'درسدن',
            'Leipzig' => 'لايبزيغ',
            'Bonn' => 'بون',
            'Heidelberg' => 'هايدلبرغ',
            'Göttingen' => 'غوتينغن',
            'Tübingen' => 'توبينغن',
            'Freiburg' => 'فرايبورغ',
            'Erlangen' => 'إرلانغن',
            'Bochum' => 'بوخوم',
            'Dortmund' => 'دورتموند',
            'Duisburg' => 'دويسبورغ',
            'Essen' => 'إسن',
            'Bremen' => 'بريمن',
            'Hannover' => 'هانوفر',
            'Kassel' => 'كاسل',
            'Kiel' => 'كيل',
            'Lübeck' => 'لوبيك',
            'Mainz' => 'ماينتس',
            'Saarbrücken' => 'زاربروكين',
            'Trier' => 'ترير',
            'Ulm' => 'أولم',
            'Wuppertal' => 'وبرتال',
            'Aachen' => 'آخن',
            'Bamberg' => 'بامبرغ',
            'Bayreuth' => 'بايرويت',
            'Chemnitz' => 'تشيمنيتز',
            'Cottbus' => 'كوتبوس',
            'Darmstadt' => 'دارمشتات',
            'Flensburg' => 'فلنسبورغ',
            'Greifswald' => 'غرايفسفالد',
            'Hagen' => 'هاغن',
            'Hildesheim' => 'هيلدسهايم',
            'Ilmenau' => 'إلمنو',
            'Jena' => 'ينا',
            'Kaiserslautern' => 'كايسرسلاوترن',
            'Magdeburg' => 'ماغديبورغ',
            'Marburg' => 'ماربورغ',
            'Oldenburg' => 'أولدنبورغ',
            'Osnabrück' => 'أوسنابروك',
            'Paderborn' => 'بادربورن',
            'Potsdam' => 'بوتسدام',
            'Regensburg' => 'ريغنسبورغ',
            'Rostock' => 'روستوك',
            'Siegen' => 'زيغن',
            'Weimar' => 'فايمار',
            'Würzburg' => 'فورتسبورغ',
            'Zwickau' => 'زفيكاو',
        ];

        $arabicName = $englishName;
        foreach ($translations as $english => $arabic) {
            $arabicName = str_replace($english, $arabic, $arabicName);
        }

        return $arabicName;
    }

    private function mapType($type)
    {
        $type = strtolower($type);
        if (strpos($type, 'technical') !== false || strpos($type, 'technische') !== false) {
            return 'technical';
        } elseif (strpos($type, 'private') !== false) {
            return 'private';
        } else {
            return 'public';
        }
    }

    private function generateDescription($name, $city)
    {
        return "{$name} is a renowned higher education institution located in {$city}, Germany. The university offers a wide range of undergraduate and graduate programs across various disciplines, combining academic excellence with practical innovation. With a strong commitment to research and teaching, {$name} provides students with a comprehensive educational experience that prepares them for successful careers in their chosen fields.";
    }

    private function generateArabicDescription($name, $city)
    {
        $cityArabic = $this->translateToArabic($city);
        return "{$name} هي مؤسسة تعليمية عالية مرموقة تقع في {$cityArabic}، ألمانيا. تقدم الجامعة مجموعة واسعة من البرامج الجامعية والدراسات العليا في مختلف التخصصات، وتجمع بين التميز الأكاديمي والابتكار العملي. مع التزام قوي بالبحث والتدريس، توفر {$name} للطلاب تجربة تعليمية شاملة تعدهم لمسارات مهنية ناجحة في المجالات التي يختارونها.";
    }
}

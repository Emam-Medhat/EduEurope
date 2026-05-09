<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\Country;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MasterUniversitySeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('data/universities.json');
        if (!File::exists($jsonPath)) {
            $this->command->error("Universities JSON file not found at: {$jsonPath}");
            return;
        }

        $universities = json_decode(File::get($jsonPath), true);
        
        $this->command->info("Seeding " . count($universities) . " universities...");

        foreach ($universities as $data) {
            // Find country by code or name
            $country = null;
            if (!empty($data['country_code'])) {
                $country = Country::where('code', $data['country_code'])->first();
            }
            if (!$country && !empty($data['country_name'])) {
                $cName = $data['country_name'];
                // Mapping
                $mapping = [
                    'United States' => 'United States',
                    'USA' => 'United States',
                    'United Kingdom' => 'United Kingdom',
                    'UK' => 'United Kingdom',
                    'Republic of Ireland' => 'Ireland',
                    'Eire' => 'Ireland',
                    'Vatican City State (Holy See)' => 'Vatican City',
                    'Holy See' => 'Vatican City',
                ];
                if (isset($mapping[$cName])) {
                    $cName = $mapping[$cName];
                }
                $country = Country::where('name_en', $cName)->first();
            }

            if (!$country) {
                $this->command->warn("Country not found for university: {$data['name_en']}. Skipping.");
                continue;
            }

            $slug = $data['slug'] ?? Str::slug($data['name_en']);
            
            University::updateOrCreate(
                ['slug' => $slug],
                [
                    'country_id' => $country->id,
                    'name_en' => $data['name_en'],
                    'name_ar' => $data['name_ar'] ?? $data['name_en'],
                    'city' => $data['city'] ?? null,
                    'type' => $data['type'] ?? 'public',
                    'qs_ranking' => $data['qs_ranking'] ?? null,
                    'the_ranking' => $data['the_ranking'] ?? null,
                    'founded_year' => $data['founded_year'] ?? null,
                    'student_count' => $data['student_count'] ?? null,
                    'acceptance_rate' => $data['acceptance_rate'] ?? null,
                    'tuition_min' => $data['tuition_min'] ?? $data['tuition_in_state'] ?? null,
                    'tuition_max' => $data['tuition_max'] ?? $data['tuition_out_state'] ?? null,
                    'website_url' => $data['website_url'] ?? null,
                    'email' => $data['email'] ?? ('info@' . $slug . '.edu'),
                    'logo_url' => $data['logo_url'] ?? null,
                    'description' => $data['description'] ?? null,
                    'description_ar' => $data['description_ar'] ?? $data['description'] ?? null,
                    'is_active' => true,
                    'is_verified' => true,
                    'is_featured' => isset($data['is_featured']) ? ($data['is_featured'] === 'true' || $data['is_featured'] === true) : false,
                    'status' => 'published',
                ]
            );
        }

        $this->command->info("Master University Seeder completed.");
    }
}

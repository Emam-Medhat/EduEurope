<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;
use App\Models\Country;
use App\Models\Degree;
use App\Models\University;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MasterScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('data/scholarships.json');
        if (!File::exists($jsonPath)) {
            $this->command->error("Scholarships JSON file not found at: {$jsonPath}");
            return;
        }

        $scholarships = json_decode(File::get($jsonPath), true);
        
        $countries = Country::all()->keyBy('name_en');
        $degrees = Degree::all()->keyBy('name');
        $universities = University::all()->keyBy('name_en');

        $this->command->info("Seeding " . count($scholarships) . " scholarships...");

        foreach ($scholarships as $data) {
            $countryId = $this->getCountryId($countries, $data);
            $degreeId = $this->getDegreeId($degrees, $data);
            $universityId = $this->getUniversityId($universities, $data);

            if (!$countryId || !$degreeId) {
                $this->command->warn("Missing country or degree for: {$data['title']}. Skipping.");
                continue;
            }

            Scholarship::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'description_ar' => $data['description_ar'] ?? $data['description'] ?? null,
                    'provider_name' => $data['provider_name'] ?? null,
                    'funding_type' => $data['funding_type'] ?? 'full',
                    'country_id' => $countryId,
                    'degree_id' => $degreeId,
                    'university_id' => $universityId,
                    'total_value' => $data['total_value'] ?? 0,
                    'application_deadline' => $data['application_deadline'] ?? null,
                    'application_link' => $data['application_link'] ?? null,
                    'is_verified' => true,
                    'is_featured' => isset($data['is_featured']) ? ($data['is_featured'] === 'true' || $data['is_featured'] === true) : false,
                    'status' => 'published',
                    'views_count' => 0,
                    'saves_count' => 0,
                ]
            );
        }

        $this->command->info("Master Scholarship Seeder completed.");
    }

    private function getCountryId($countries, $data)
    {
        $name = $data['country_name'] ?? null;
        if (!$name && isset($data['country_id'])) {
            // Some old data might have country_id as a result of previous logic, but we need fresh lookup
            return $data['country_id'];
        }

        if (isset($countries[$name])) {
            return $countries[$name]->id;
        }

        return null;
    }

    private function getDegreeId($degrees, $data)
    {
        $name = $data['degree_name'] ?? null;
        if (!$name && isset($data['degree_id'])) {
            return $data['degree_id'];
        }

        if (isset($degrees[$name])) {
            return $degrees[$name]->id;
        }

        // Try mapping 'Undergraduate' to 'Bachelor'
        if ($name === 'Undergraduate') return $degrees['Bachelor']->id ?? null;

        return null;
    }

    private function getUniversityId($universities, $data)
    {
        $name = $data['university_name'] ?? null;
        if (!$name && isset($data['university_id'])) {
            return $data['university_id'];
        }

        if (isset($universities[$name])) {
            return $universities[$name]->id;
        }

        return null;
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;
use App\Models\University;
use App\Models\Degree;
use App\Models\Country;
use Illuminate\Support\Str;

class ScholarshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $scholarships = [
            // Harvard Scholarships
            [
                'title' => 'Harvard College Financial Aid',
                'university_slug' => 'harvard-university',
                'provider_name' => 'Harvard University',
                'funding_type' => 'full',
                'total_value' => 75000,
                'degree_level' => 'Bachelor',
                'country_code' => 'US',
                'description' => 'Harvard College offers need-based financial aid to all admitted students.',
                'application_deadline' => '2024-02-01',
                'website_url' => 'https://college.harvard.edu/financial-aid',
            ],
            [
                'title' => 'Harvard MBA Scholarship',
                'university_slug' => 'harvard-university',
                'provider_name' => 'Harvard Business School',
                'funding_type' => 'partial',
                'total_value' => 50000,
                'degree_level' => 'Master',
                'country_code' => 'US',
                'description' => 'Merit-based scholarships for outstanding MBA candidates at Harvard Business School.',
                'application_deadline' => '2024-03-01',
                'website_url' => 'https://www.hbs.edu/mba/admissions/financial-aid/Pages/default.aspx',
            ],
            // MIT Scholarships
            [
                'title' => 'MIT Financial Aid',
                'university_slug' => 'massachusetts-institute-of-technology-mit',
                'provider_name' => 'MIT',
                'funding_type' => 'full',
                'total_value' => 80000,
                'degree_level' => 'Bachelor',
                'country_code' => 'US',
                'description' => 'MIT provides need-based financial aid to undergraduate students.',
                'application_deadline' => '2024-02-15',
                'website_url' => 'https://sfs.mit.edu/undergraduate-financial-aid',
            ],
            [
                'title' => 'MIT Graduate Fellowship',
                'university_slug' => 'massachusetts-institute-of-technology-mit',
                'provider_name' => 'MIT',
                'funding_type' => 'full',
                'total_value' => 70000,
                'degree_level' => 'PhD',
                'country_code' => 'US',
                'description' => 'Fellowships for graduate students in science and engineering programs.',
                'application_deadline' => '2024-01-15',
                'website_url' => 'https://gradadmissions.mit.edu/financial-support',
            ],
            // Stanford Scholarships
            [
                'title' => 'Stanford Knight-Hennessy Scholars',
                'university_slug' => 'stanford-university',
                'provider_name' => 'Stanford University',
                'funding_type' => 'full',
                'total_value' => 100000,
                'degree_level' => 'Master',
                'country_code' => 'US',
                'description' => 'Graduate-level scholarship for international students at Stanford.',
                'application_deadline' => '2024-10-12',
                'website_url' => 'https://knight-hennessy.stanford.edu',
            ],
            [
                'title' => 'Stanford Undergraduate Financial Aid',
                'university_slug' => 'stanford-university',
                'provider_name' => 'Stanford University',
                'funding_type' => 'partial',
                'total_value' => 60000,
                'degree_level' => 'Bachelor',
                'country_code' => 'US',
                'description' => 'Need-based financial aid for undergraduate students.',
                'application_deadline' => '2024-02-15',
                'website_url' => 'https://financialaid.stanford.edu',
            ],
            // Oxford Scholarships
            [
                'title' => 'Rhodes Scholarship',
                'university_slug' => 'university-of-oxford',
                'provider_name' => 'Rhodes Trust',
                'funding_type' => 'full',
                'total_value' => 90000,
                'degree_level' => 'Master',
                'country_code' => 'UK',
                'description' => 'Postgraduate awards for outstanding students at Oxford University.',
                'application_deadline' => '2024-10-01',
                'website_url' => 'https://www.rhodes.ox.ac.uk',
            ],
            [
                'title' => 'Oxford-Weidenfeld-Hoffmann Scholarship',
                'university_slug' => 'university-of-oxford',
                'provider_name' => 'Oxford University',
                'funding_type' => 'full',
                'total_value' => 85000,
                'degree_level' => 'PhD',
                'country_code' => 'UK',
                'description' => 'Scholarship for graduate students from developing countries.',
                'application_deadline' => '2024-01-20',
                'website_url' => 'https://www.ox.ac.uk/admissions/graduate/fees-and-funding',
            ],
            // Caltech Scholarships
            [
                'title' => 'Caltech Undergraduate Financial Aid',
                'university_slug' => 'california-institute-of-technology-caltech',
                'provider_name' => 'Caltech',
                'funding_type' => 'full',
                'total_value' => 77000,
                'degree_level' => 'Bachelor',
                'country_code' => 'US',
                'description' => 'Need-based financial aid for undergraduate students at Caltech.',
                'application_deadline' => '2024-02-01',
                'website_url' => 'https://www.finaid.caltech.edu',
            ],
            [
                'title' => 'Caltech Graduate Fellowship',
                'university_slug' => 'california-institute-of-technology-caltech',
                'provider_name' => 'Caltech',
                'funding_type' => 'full',
                'total_value' => 80000,
                'degree_level' => 'PhD',
                'country_code' => 'US',
                'description' => 'Fellowships for graduate students in science and engineering.',
                'application_deadline' => '2024-01-15',
                'website_url' => 'https://www.gradoffice.caltech.edu/admissions/funding',
            ],
        ];

        foreach ($scholarships as $scholarshipData) {
            $university = University::where('slug', $scholarshipData['university_slug'])->first();
            $degree = Degree::where('name', $scholarshipData['degree_level'])->first();
            $country = Country::where('code', $scholarshipData['country_code'])->first();
            
            if ($university && $country && $degree) {
                Scholarship::create([
                    'university_id' => $university->id,
                    'country_id' => $country->id,
                    'degree_id' => $degree->id,
                    'title' => $scholarshipData['title'],
                    'slug' => Str::slug($scholarshipData['title']),
                    'provider_name' => $scholarshipData['provider_name'],
                    'funding_type' => $scholarshipData['funding_type'],
                    'total_value' => $scholarshipData['total_value'],
                    'description' => $scholarshipData['description'],
                    'application_deadline' => $scholarshipData['application_deadline'],
                    'application_link' => $scholarshipData['website_url'],
                    'is_verified' => true,
                    'is_featured' => true,
                    'status' => 'published',
                    'views_count' => 0,
                    'saves_count' => 0,
                ]);
            }
        }
    }
}

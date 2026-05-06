<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;
use App\Models\Country;
use App\Models\Degree;

class NewInternationalScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        $scholarships = [
            [
                'title' => 'Rhodes Scholarship',
                'description' => 'One of the oldest and most prestigious international scholarship programs, enabling outstanding young people from around the world to study at the University of Oxford.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'United Kingdom',
                'degree_names' => ['Master\'s', 'PhD'],
                'deadline' => '2024-10-15',
                'application_link' => 'https://www.rhodeshouse.ox.ac.uk/scholarships/apply',
            ],
            [
                'title' => 'Gates Cambridge Scholarship',
                'description' => 'Full-cost scholarships for outstanding applicants from outside the UK to pursue a postgraduate degree at the University of Cambridge.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'United Kingdom',
                'degree_names' => ['Master\'s', 'PhD'],
                'deadline' => '2024-12-01',
                'application_link' => 'https://www.gatescambridge.org/apply',
            ],
            [
                'title' => 'Chevening Scholarship',
                'description' => 'UK government\'s global scholarship program, offering future leaders the opportunity to study in the UK.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'United Kingdom',
                'degree_names' => ['Master\'s'],
                'deadline' => '2024-11-07',
                'application_link' => 'https://www.chevening.org/scholarships/',
            ],
            [
                'title' => 'Commonwealth Scholarship',
                'description' => 'Scholarships for citizens of Commonwealth countries to study in the UK.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'United Kingdom',
                'degree_names' => ['Master\'s', 'PhD'],
                'deadline' => '2024-12-15',
                'application_link' => 'https://cscuk.fcdo.gov.uk/scholarships/',
            ],
            [
                'title' => 'Fulbright Program (USA)',
                'description' => 'U.S. government scholarship program for international students to study in the United States.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'United States',
                'degree_names' => ['Master\'s', 'PhD'],
                'deadline' => '2024-10-15',
                'application_link' => 'https://foreign.fulbrightonline.org/',
            ],
            [
                'title' => 'DAAD Scholarship (Germany)',
                'description' => 'German Academic Exchange Service scholarships for international students to study in Germany.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'Germany',
                'degree_names' => ['Master\'s', 'PhD'],
                'deadline' => '2024-07-15',
                'application_link' => 'https://www.daad.de/en/',
            ],
            [
                'title' => 'Eiffel Excellence Scholarship (France)',
                'description' => 'French Ministry of Foreign Affairs scholarship for international students to study in France.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'France',
                'degree_names' => ['Master\'s', 'PhD'],
                'deadline' => '2024-01-10',
                'application_link' => 'https://www.campusfrance.org/en/eiffel-scholarship-program-excellence',
            ],
            [
                'title' => 'Erasmus+ Scholarship',
                'description' => 'European Union scholarship program for international students to study in Europe.',
                'funding_type' => 'Partial Scholarship',
                'country_name' => 'Germany',
                'degree_names' => ['Bachelor\'s', 'Master\'s'],
                'deadline' => '2024-03-01',
                'application_link' => 'https://ec.europa.eu/programmes/erasmus-plus/',
            ],
            [
                'title' => 'Holland Scholarship (Netherlands)',
                'description' => 'Scholarship for international students from outside the European Economic Area to study in the Netherlands.',
                'funding_type' => 'Partial Scholarship',
                'country_name' => 'Netherlands',
                'degree_names' => ['Bachelor\'s', 'Master\'s'],
                'deadline' => '2024-05-01',
                'application_link' => 'https://www.nuffic.nl/en/education/scholarships',
            ],
            [
                'title' => 'Swedish Institute (SI) Scholarship',
                'description' => 'Scholarships for international students to study in Sweden.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'Sweden',
                'degree_names' => ['Master\'s'],
                'deadline' => '2024-02-14',
                'application_link' => 'https://si.se/apply-scholarships/',
            ],
            [
                'title' => 'Swiss Government Excellence Scholarship',
                'description' => 'Scholarships for international students to study in Switzerland.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'Switzerland',
                'degree_names' => ['Master\'s', 'PhD'],
                'deadline' => '2024-12-01',
                'application_link' => 'https://www.sbfi.admin.ch/sbfi/en/home/education/swiss-government-excellence-scholarships-for-foreign-students.html',
            ],
            [
                'title' => 'ETH Zurich Excellence Scholarship',
                'description' => 'Excellence scholarship program for international students at ETH Zurich.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'Switzerland',
                'degree_names' => ['Master\'s'],
                'deadline' => '2024-12-15',
                'application_link' => 'https://ethz.ch/en/studies/fees-finances/scholarships/excellence-scholarships.html',
            ],
            [
                'title' => 'Stipendium Hungaricum (Hungary)',
                'description' => 'Hungarian government scholarship for international students to study in Hungary.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'Hungary',
                'degree_names' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'deadline' => '2024-01-31',
                'application_link' => 'https://stipendiumhungaricum.hu/',
            ],
            [
                'title' => 'Turkiye Scholarships (YTB)',
                'description' => 'Turkish government scholarship for international students to study in Turkey.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'Turkey',
                'degree_names' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'deadline' => '2024-02-20',
                'application_link' => 'https://turkiyeburslari.gov.tr/',
            ],
            [
                'title' => 'Russian Government Scholarship',
                'description' => 'Russian government scholarship for international students to study in Russia.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'Russia',
                'degree_names' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'deadline' => '2024-05-15',
                'application_link' => 'https://education-in-russia.com/',
            ],
            [
                'title' => 'Australia Awards',
                'description' => 'Australian government scholarship for international students to study in Australia.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'Australia',
                'degree_names' => ['Master\'s', 'PhD'],
                'deadline' => '2024-04-30',
                'application_link' => 'https://www.australiaawards.gov.au/',
            ],
            [
                'title' => 'MEXT Scholarship (Japan)',
                'description' => 'Japanese government scholarship for international students to study in Japan.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'Japan',
                'degree_names' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'deadline' => '2024-06-01',
                'application_link' => 'https://www.mext.go.jp/a_menu/koutou/ryugaku/06032818.htm',
            ],
            [
                'title' => 'Korean Government Scholarship (GKS/KGSP)',
                'description' => 'Korean government scholarship for international students to study in South Korea.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'South Korea',
                'degree_names' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'deadline' => '2024-09-15',
                'application_link' => 'https://www.studyinkorea.go.kr/en/index.do',
            ],
            [
                'title' => 'China Scholarship Council (CSC)',
                'description' => 'Chinese government scholarship for international students to study in China.',
                'funding_type' => 'Full Scholarship',
                'country_name' => 'China',
                'degree_names' => ['Bachelor\'s', 'Master\'s', 'PhD'],
                'deadline' => '2024-04-30',
                'application_link' => 'https://www.csc.edu.cn/',
            ],
        ];

        foreach ($scholarships as $scholarshipData) {
            $country = Country::where('name_en', $scholarshipData['country_name'])->first();
            
            if ($country) {
                $scholarship = Scholarship::create([
                    'title' => $scholarshipData['title'],
                    'description' => $scholarshipData['description'],
                    'funding_type' => $scholarshipData['funding_type'],
                    'country_id' => $country->id,
                    'deadline' => $scholarshipData['deadline'],
                    'application_link' => $scholarshipData['application_link'],
                    'is_active' => true,
                    'is_featured' => true,
                ]);

                // Attach degrees
                foreach ($scholarshipData['degree_names'] as $degreeName) {
                    $degree = Degree::where('name_en', $degreeName)->first();
                    if ($degree) {
                        $scholarship->degrees()->attach($degree->id);
                    }
                }
            }
        }
    }
}

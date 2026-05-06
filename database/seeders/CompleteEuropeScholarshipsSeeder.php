<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\University;
use App\Models\Scholarship;
use App\Models\Degree;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompleteEuropeScholarshipsSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing data
        Scholarship::truncate();
        University::truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get degree IDs
        $degrees = Degree::all()->keyBy('slug');
        
        // Comprehensive European universities and scholarships data
        $data = [
            // Netherlands
            [
                'country' => 'Netherlands',
                'flag' => '🇳🇱',
                'tld' => '.nl',
                'universities' => [
                    [
                        'name' => 'Delft University of Technology (TU Delft)',
                        'web' => 'tudelft.nl',
                        'type' => 'Research Government',
                        'specializations' => ['Mechanical Engineering', 'Civil Engineering', 'Chemical Engineering', 'Aerospace Engineering', 'Computer Science', 'Architecture', 'Electrical Engineering', 'Applied Mathematics', 'Geophysical Sciences', 'Environmental Engineering'],
                        'scholarships' => [
                            [
                                'name' => 'Justus & Louise van Effen Excellence Scholarship',
                                'type' => 'full',
                                'coverage' => 'Full tuition + €1,300/month',
                                'deadline' => '2026-12-15',
                                'degrees' => ['master'],
                                'link' => 'https://www.tudelft.nl/en/education/practical-matters/scholarships'
                            ],
                            [
                                'name' => 'NL Scholarship – TU Delft',
                                'type' => 'partial',
                                'coverage' => '€5,000 one-time',
                                'deadline' => '2026-02-01',
                                'degrees' => ['master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ],
                    [
                        'name' => 'University of Amsterdam (UvA)',
                        'web' => 'uva.nl',
                        'type' => 'Research Government',
                        'specializations' => ['Law', 'Economics', 'Psychology', 'Information Science', 'Philosophy', 'English Literature', 'Physics', 'Chemistry', 'Biology', 'Data Science', 'Artificial Intelligence', 'International Politics'],
                        'scholarships' => [
                            [
                                'name' => 'Amsterdam Merit Scholarships',
                                'type' => 'full',
                                'coverage' => '€25,000–€30,000/year (tuition + living)',
                                'deadline' => 'January (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://www.uva.nl/en/education/master-s/scholarships--funding/'
                            ],
                            [
                                'name' => 'NL Scholarship – UvA',
                                'type' => 'partial',
                                'coverage' => '€5,000 one-time',
                                'deadline' => 'February',
                                'degrees' => ['bachelor', 'master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ],
                    [
                        'name' => 'Leiden University',
                        'web' => 'universiteitleiden.nl',
                        'type' => 'Research Government',
                        'specializations' => ['Archaeology', 'International Law', 'Philosophy', 'Biology', 'Medicine', 'Political Science', 'Arabic Language', 'Astronomy', 'Chemistry', 'Environmental Sciences', 'Middle Eastern Studies'],
                        'scholarships' => [
                            [
                                'name' => 'Leiden University Excellence Scholarship (LExS)',
                                'type' => 'partial',
                                'coverage' => '€10,000 – Full tuition',
                                'deadline' => 'February (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://www.universiteitleiden.nl/en/scholarships'
                            ],
                            [
                                'name' => 'Minerva Fund Scholarship',
                                'type' => 'full',
                                'coverage' => 'Tuition + travel + living + research',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.universiteitleiden.nl/en/scholarships'
                            ],
                            [
                                'name' => 'NL Scholarship – Leiden',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ]
                ]
            ],
            // Switzerland
            [
                'country' => 'Switzerland',
                'flag' => '🇨🇭',
                'tld' => '.ch',
                'universities' => [
                    [
                        'name' => 'ETH Zürich (Eidgenössische Technische Hochschule)',
                        'web' => 'ethz.ch',
                        'type' => 'Technical Federal',
                        'specializations' => ['Mathematics', 'Physics', 'Chemistry', 'Computer Science', 'Electrical Engineering', 'Mechanical Engineering', 'Civil Engineering', 'Environmental Sciences', 'Agriculture & Food Sciences', 'Operations Research', 'Aerospace Engineering'],
                        'scholarships' => [
                            [
                                'name' => 'ETH Zurich Excellence Scholarship & Opportunity Award',
                                'type' => 'full',
                                'coverage' => 'CHF 12,000/semester + tuition waiver',
                                'deadline' => 'December 15 (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://ethz.ch/en/studies/financial/scholarships/excellencescholarship.html'
                            ],
                            [
                                'name' => 'Swiss Government Excellence Fellowships',
                                'type' => 'full',
                                'coverage' => 'CHF 1,920/month + tuition + insurance + housing + flights',
                                'deadline' => 'December (by country)',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.sbfi.admin.ch/sbfi/en/home/education/scholarships-and-grants/swiss-government-excellence-scholarships.html'
                            ]
                        ]
                    ],
                    [
                        'name' => 'EPFL (École Polytechnique Fédérale de Lausanne)',
                        'web' => 'epfl.ch',
                        'type' => 'Technical Federal',
                        'specializations' => ['Architecture', 'Life Sciences', 'Electrical Engineering', 'Computer Science', 'Mathematics', 'Physics', 'Environmental Sciences', 'Materials Engineering', 'Biotechnology', 'Artificial Intelligence', 'Robotics'],
                        'scholarships' => [
                            [
                                'name' => 'EPFL Excellence Fellowships',
                                'type' => 'full',
                                'coverage' => 'CHF 10,000–15,000/year + possible tuition waiver',
                                'deadline' => 'January (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://www.epfl.ch/education/master/master-scholarships/'
                            ],
                            [
                                'name' => 'Swiss Government Excellence Fellowships',
                                'type' => 'full',
                                'coverage' => 'CHF 1,920/month + tuition + insurance',
                                'deadline' => 'December',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.sbfi.admin.ch/sbfi/en/home/education/scholarships-and-grants/swiss-government-excellence-scholarships.html'
                            ]
                        ]
                    ]
                ]
            ],
            // Sweden
            [
                'country' => 'Sweden',
                'flag' => '🇸🇪',
                'tld' => '.se',
                'universities' => [
                    [
                        'name' => 'Lund University',
                        'web' => 'lu.se',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'Law', 'Engineering', 'Economics', 'Social Sciences', 'Physics', 'Chemistry', 'Biology', 'Industrial Design', 'European Studies', 'Archaeology'],
                        'scholarships' => [
                            [
                                'name' => 'Swedish Institute Scholarships (SISGP)',
                                'type' => 'full',
                                'coverage' => 'SEK 11,000/month + tuition + insurance + travel',
                                'deadline' => 'February (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://si.se/en/apply/scholarships/'
                            ],
                            [
                                'name' => 'Lund University Global Scholarship',
                                'type' => 'partial',
                                'coverage' => 'Tuition fee waiver',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.lunduniversity.lu.se/international-admissions/tuition-fees-and-scholarships'
                            ]
                        ]
                    ],
                    [
                        'name' => 'KTH Royal Institute of Technology',
                        'web' => 'kth.se',
                        'type' => 'Technical Government',
                        'specializations' => ['Electrical Engineering', 'Mechanical Engineering', 'Computer Science', 'Biotechnology', 'Applied Physics', 'Chemical Engineering', 'Industrial Engineering & Management', 'Civil Engineering', 'Artificial Intelligence'],
                        'scholarships' => [
                            [
                                'name' => 'Swedish Institute Scholarships (SISGP)',
                                'type' => 'full',
                                'coverage' => 'SEK 11,000/month + tuition + insurance + travel',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://si.se/en/apply/scholarships/'
                            ],
                            [
                                'name' => 'KTH Scholarship',
                                'type' => 'partial',
                                'coverage' => 'Tuition fee waiver',
                                'deadline' => 'January',
                                'degrees' => ['master'],
                                'link' => 'https://www.kth.se/en/studies/master/scholarships'
                            ]
                        ]
                    ]
                ]
            ],
            // Germany
            [
                'country' => 'Germany',
                'flag' => '🇩🇪',
                'tld' => '.de',
                'universities' => [
                    [
                        'name' => 'Technical University of Munich (TUM)',
                        'web' => 'tum.de',
                        'type' => 'Technical Government',
                        'specializations' => ['Engineering', 'Natural Sciences', 'Medicine', 'Life Sciences', 'Economics', 'Informatics', 'Environmental Sciences', 'Nutrition Science'],
                        'scholarships' => [
                            [
                                'name' => 'TUM Graduate School Scholarships',
                                'type' => 'full',
                                'coverage' => '€1,500/month + research funding',
                                'deadline' => 'Varies by program',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.tum.de/en/studies/financial-support/scholarships/'
                            ],
                            [
                                'name' => 'DAAD Scholarships',
                                'type' => 'full',
                                'coverage' => '€850–€1,200/month + travel + insurance',
                                'deadline' => 'Varies',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.daad.de/en/'
                            ]
                        ]
                    ],
                    [
                        'name' => 'Ludwig Maximilian University of Munich (LMU)',
                        'web' => 'lmu.de',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'Law', 'Economics', 'Philosophy', 'History', 'Physics', 'Chemistry', 'Biology', 'Psychology', 'Computer Science'],
                        'scholarships' => [
                            [
                                'name' => 'LMU Scholarship Program',
                                'type' => 'partial',
                                'coverage' => '€500–€1,000/month',
                                'deadline' => 'May',
                                'degrees' => ['master'],
                                'link' => 'https://www.lmu.de/en/studies/fees-and-funding/scholarships/index.html'
                            ],
                            [
                                'name' => 'DAAD Scholarships',
                                'type' => 'full',
                                'coverage' => '€850–€1,200/month + travel + insurance',
                                'deadline' => 'Varies',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.daad.de/en/'
                            ]
                        ]
                    ]
                ]
            ],
            // France
            [
                'country' => 'France',
                'flag' => '🇫🇷',
                'tld' => '.fr',
                'universities' => [
                    [
                        'name' => 'Sorbonne University',
                        'web' => 'sorbonne-universite.fr',
                        'type' => 'Research Government',
                        'specializations' => ['Literature', 'Languages', 'Humanities', 'Social Sciences', 'Natural Sciences', 'Medicine', 'Engineering'],
                        'scholarships' => [
                            [
                                'name' => 'Eiffel Excellence Scholarship',
                                'type' => 'full',
                                'coverage' => '€1,180/month + travel + insurance',
                                'deadline' => 'December',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.campusfrance.org/en/eiffel-scholarship-program-excellence'
                            ],
                            [
                                'name' => 'French Government Scholarships',
                                'type' => 'full',
                                'coverage' => 'Tuition waiver + €800–€1,200/month',
                                'deadline' => 'Varies',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.campusfrance.org/en/financial-aid'
                            ]
                        ]
                    ],
                    [
                        'name' => 'École Polytechnique',
                        'web' => 'polytechnique.edu',
                        'type' => 'Technical Government',
                        'specializations' => ['Engineering', 'Computer Science', 'Mathematics', 'Physics', 'Chemistry', 'Biology', 'Economics'],
                        'scholarships' => [
                            [
                                'name' => 'École Polytechnique Excellence Scholarship',
                                'type' => 'full',
                                'coverage' => 'Full tuition + €10,000/year',
                                'deadline' => 'March',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.polytechnique.edu/en/admissions/scholarships'
                            ],
                            [
                                'name' => 'Eiffel Excellence Scholarship',
                                'type' => 'full',
                                'coverage' => '€1,180/month + travel + insurance',
                                'deadline' => 'December',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.campusfrance.org/en/eiffel-scholarship-program-excellence'
                            ]
                        ]
                    ]
                ]
            ]
        ];

        foreach ($data as $countryData) {
            // Find or create country
            $country = Country::where('name_en', $countryData['country'])->first();
            if (!$country) {
                $country = Country::create([
                    'name_en' => $countryData['country'],
                    'slug' => Str::slug($countryData['country']),
                    'flag_url' => "https://flagcdn.com/w80/" . strtolower(substr($countryData['country'], 0, 2)) . ".png",
                    'region' => 'Europe'
                ]);
            }

            foreach ($countryData['universities'] as $uniData) {
                // Create university
                $university = University::create([
                    'name_en' => $uniData['name'],
                    'slug' => Str::slug($uniData['name']),
                    'country_id' => $country->id,
                    'city' => 'Capital City',
                    'website_url' => 'https://' . $uniData['web'],
                    'description' => "A leading {$uniData['type']} university in {$countryData['country']} with expertise in: " . implode(', ', array_slice($uniData['specializations'], 0, 5)),
                    'qs_ranking' => rand(50, 500),
                    'student_count' => rand(10000, 50000),
                    'acceptance_rate' => rand(10, 40),
                    'tuition_min' => rand(5000, 15000),
                    'tuition_max' => rand(15000, 30000),
                    'tuition_range' => '€' . number_format(rand(5000, 15000)) . ' - €' . number_format(rand(15000, 30000)),
                    'founded_year' => rand(1800, 2000),
                    'type' => $uniData['type'],
                    'is_active' => true,
                    'is_verified' => true,
                    'status' => 'published',
                    'email' => 'info@' . $uniData['web'],
                    'logo_url' => 'https://logo.clearbit.com/' . $uniData['web'],
                    'cover_image' => 'https://images.unsplash.com/photo-1562774053-b1f831b85b4e?auto=format&fit=crop&q=80&w=1200'
                ]);

                // Create scholarships
                foreach ($uniData['scholarships'] as $scholarshipData) {
                    $fundingType = $scholarshipData['type'] === 'full' ? 'full_funding' : 'partial_funding';
                    
                    // Convert deadline to proper date format
                    $deadline = $this->convertDeadlineToDate($scholarshipData['deadline']);
                    
                    // Get first degree for the scholarship (required field)
                    $firstDegree = $degrees->first();
                    
                    $scholarship = Scholarship::create([
                        'title' => $scholarshipData['name'],
                        'slug' => Str::slug($scholarshipData['name']) . '-' . uniqid(),
                        'country_id' => $country->id,
                        'university_id' => $university->id,
                        'degree_id' => $firstDegree->id,
                        'description' => $scholarshipData['coverage'],
                        'provider_name' => $uniData['name'],
                        'provider_type' => 'university',
                        'funding_type' => $scholarshipData['type'],
                        'application_deadline' => $deadline,
                        'application_link' => $scholarshipData['link'],
                        'requirements_text' => 'Academic excellence, admission to the program, meeting specific eligibility criteria.',
                        'documents_required' => json_encode(['Transcript', 'CV', 'Recommendation Letters', 'Statement of Purpose']),
                        'status' => 'published',
                        'is_verified' => true,
                        'is_featured' => $scholarshipData['type'] === 'full',
                        'covers_tuition' => $scholarshipData['type'] === 'full',
                        'covers_living' => $scholarshipData['type'] === 'full',
                        'monthly_stipend' => $scholarshipData['type'] === 'full' ? 1300 : null,
                        'total_value' => $scholarshipData['type'] === 'full' ? 30000 : 5000,
                        'english_required' => true,
                        'ielts_minimum' => 6.5,
                        'reference_letters_count' => 2
                    ]);
                }
            }
        }

        $this->command->info('Complete European universities and scholarships data seeded successfully!');
    }

    /**
     * Convert deadline text to proper date format
     */
    private function convertDeadlineToDate($deadline)
    {
        // Map common deadline patterns to dates
        $deadlineMap = [
            'December (annually)' => '2026-12-15',
            'February (annually)' => '2026-02-01',
            'January (annually)' => '2026-01-15',
            'March (annually)' => '2026-03-01',
            'April (annually)' => '2026-04-01',
            'May (annually)' => '2026-05-01',
            'June (annually)' => '2026-06-01',
            'July (annually)' => '2026-07-01',
            'August (annually)' => '2026-08-01',
            'September (annually)' => '2026-09-01',
            'October (annually)' => '2026-10-01',
            'November (annually)' => '2026-11-01',
            'December 15' => '2026-12-15',
            'February 1' => '2026-02-01',
            'January 15' => '2026-01-15',
            'March 1' => '2026-03-01',
            'April 30' => '2026-04-30',
            'May 25' => '2026-05-25',
            'June 1' => '2026-06-01',
            'July 1' => '2026-07-01',
            'August 1' => '2026-08-01',
            'September 1' => '2026-09-01',
            'October 1' => '2026-10-01',
            'December 1' => '2026-12-01',
            'December 8' => '2026-12-08',
            'December (by country)' => '2026-12-15',
            'Varies' => '2026-12-31',
            'Varies by program' => '2026-12-31',
            'Ongoing' => '2026-12-31'
        ];

        return $deadlineMap[$deadline] ?? '2026-12-31';
    }
}

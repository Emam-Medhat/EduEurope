<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\University;
use App\Models\Scholarship;
use App\Models\Degree;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompleteEuropeDatasetSeeder extends Seeder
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
        $firstDegree = $degrees->first();
        
        // Complete European universities and scholarships data from the HTML file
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
                                'deadline' => 'December (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://www.tudelft.nl/en/education/practical-matters/scholarships'
                            ],
                            [
                                'name' => 'NL Scholarship – TU Delft',
                                'type' => 'partial',
                                'coverage' => '€5,000 one-time',
                                'deadline' => 'February (annually)',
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
                    ],
                    [
                        'name' => 'University of Groningen (RUG)',
                        'web' => 'rug.nl',
                        'type' => 'Research Government',
                        'specializations' => ['Economics', 'Medicine', 'Pharmacy', 'Law', 'Computer Science', 'Physics', 'Mathematics', 'Environmental Sciences', 'Industrial Engineering', 'Design', 'Business'],
                        'scholarships' => [
                            [
                                'name' => 'Eric Bleumink Fund Scholarship',
                                'type' => 'full',
                                'coverage' => 'Full tuition + travel + living + books + insurance',
                                'deadline' => 'February 1 (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://www.rug.nl/education/scholarships/'
                            ],
                            [
                                'name' => 'NL Scholarship – RUG',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February 1',
                                'degrees' => ['master'],
                                'link' => 'https://www.rug.nl/education/master/international-students/financial-matters/holland-scholarship/'
                            ]
                        ]
                    ],
                    [
                        'name' => 'Utrecht University',
                        'web' => 'uu.nl',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'Pharmacy', 'Biology', 'Geography', 'History', 'Philosophy', 'Law', 'Economics', 'Psychology', 'Environmental Sciences', 'Artificial Intelligence', 'Computer Science'],
                        'scholarships' => [
                            [
                                'name' => 'Utrecht Excellence Scholarship',
                                'type' => 'full',
                                'coverage' => 'Full tuition + €11,000/year for living',
                                'deadline' => 'February 1 (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://www.uu.nl/en/education/master-s-programmes/grants-and-scholarships/utrecht-excellence-scholarships'
                            ],
                            [
                                'name' => 'NL Scholarship – UU',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ],
                    [
                        'name' => 'Maastricht University (UM)',
                        'web' => 'maastrichtuniversity.nl',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'Law', 'Psychology', 'Economics', 'Health Sciences', 'Cultural Sciences', 'Engineering', 'International Business', 'Data Science'],
                        'scholarships' => [
                            [
                                'name' => 'UM NL High Potential Scholarship',
                                'type' => 'full',
                                'coverage' => 'Full tuition + €20,150/year (€1,550/month) + insurance + visa',
                                'deadline' => 'December 8, 2025',
                                'degrees' => ['master'],
                                'link' => 'https://www.maastrichtuniversity.nl/education/financial-support/scholarships'
                            ],
                            [
                                'name' => 'NL Scholarship – UM',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ],
                    [
                        'name' => 'Radboud University',
                        'web' => 'ru.nl',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'Law', 'Philosophy', 'Theology', 'Mathematics', 'Physics', 'Chemistry', 'Computer Science', 'Political Sciences', 'Management'],
                        'scholarships' => [
                            [
                                'name' => 'Radboud Scholarship Programme',
                                'type' => 'full',
                                'coverage' => 'Tuition waiver + insurance + visa + residence',
                                'deadline' => 'April (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://www.ru.nl/en/education/bachelors-and-masters/scholarships/radboud-scholarship'
                            ],
                            [
                                'name' => 'NL Scholarship – Radboud',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ],
                    [
                        'name' => 'Eindhoven University of Technology (TU/e)',
                        'web' => 'tue.nl',
                        'type' => 'Technical Research',
                        'specializations' => ['Electrical Engineering', 'Mechanical Engineering', 'Applied Physics', 'Industrial Engineering', 'Mathematics', 'Building and Design Sciences', 'Data Science', 'Renewable Energy'],
                        'scholarships' => [
                            [
                                'name' => 'Holland Scholarship – TU/e',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February – April',
                                'degrees' => ['bachelor', 'master'],
                                'link' => 'https://www.tue.nl/en/education/student-services/finance-and-scholarships/'
                            ],
                            [
                                'name' => 'TU/e Excellence Scholarship',
                                'type' => 'partial',
                                'coverage' => 'Partial tuition waiver',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.tue.nl/en/education/student-services/finance-and-scholarships/'
                            ]
                        ]
                    ],
                    [
                        'name' => 'Wageningen University & Research (WUR)',
                        'web' => 'wur.nl',
                        'type' => 'Agricultural Research',
                        'specializations' => ['Food Science', 'Agriculture and Environment', 'Land Management', 'Microbiology', 'Plant Science', 'Agricultural Economics', 'Global Food Security', 'Biotechnology'],
                        'scholarships' => [
                            [
                                'name' => 'WUR Scholarship for Excellence',
                                'type' => 'full',
                                'coverage' => 'Full tuition + €11,000/year',
                                'deadline' => 'February 1',
                                'degrees' => ['master'],
                                'link' => 'https://www.wur.nl/en/education/master-programmes/scholarship-and-funding.htm'
                            ],
                            [
                                'name' => 'Holland Scholarship – WUR',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ],
                    [
                        'name' => 'University of Twente',
                        'web' => 'utwente.nl',
                        'type' => 'Technical Research',
                        'specializations' => ['Aerospace Engineering', 'Environmental Engineering', 'Computer Science', 'Applied Physics', 'Business', 'Management & Technology', 'Nanoscience'],
                        'scholarships' => [
                            [
                                'name' => 'University of Twente Scholarship (UTS)',
                                'type' => 'partial',
                                'coverage' => '€3,000 – €22,000 (partial to full)',
                                'deadline' => 'February 1 (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://www.utwente.nl/en/education/scholarships/'
                            ],
                            [
                                'name' => 'NL Scholarship – UT',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ],
                    [
                        'name' => 'VU Amsterdam (Vrije Universiteit)',
                        'web' => 'vu.nl',
                        'type' => 'Research Government',
                        'specializations' => ['Social Sciences', 'Business & Economics', 'Medicine', 'Law', 'Humanities', 'Philosophy', 'Earth Sciences', 'Mathematics', 'Psychology'],
                        'scholarships' => [
                            [
                                'name' => 'VU Fellowship Programme',
                                'type' => 'partial',
                                'coverage' => '€15,000 – €25,000 partial',
                                'deadline' => 'March (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://vu.nl/en/education/master/scholarships-and-funding'
                            ],
                            [
                                'name' => 'NL Scholarship – VU',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ],
                    [
                        'name' => 'Erasmus University Rotterdam',
                        'web' => 'eur.nl',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'Business & Management', 'Law', 'Economics', 'Philosophy', 'History', 'Social Sciences', 'Psychology', 'Public Health'],
                        'scholarships' => [
                            [
                                'name' => 'Erasmus Trustfonds Scholarship',
                                'type' => 'full',
                                'coverage' => 'Full tuition + €12,000/year for living',
                                'deadline' => 'January 15 (annually)',
                                'degrees' => ['master'],
                                'link' => 'https://www.eur.nl/en/master/scholarship'
                            ],
                            [
                                'name' => 'NL Scholarship – EUR',
                                'type' => 'partial',
                                'coverage' => '€5,000',
                                'deadline' => 'February',
                                'degrees' => ['master'],
                                'link' => 'https://www.studyinnl.org/finances/nl-scholarship'
                            ]
                        ]
                    ],
                    [
                        'name' => 'Tilburg University',
                        'web' => 'tilburguniversity.edu',
                        'type' => 'Research Government',
                        'specializations' => ['Economics', 'Business Administration', 'Law', 'Social Sciences', 'Theology', 'Philosophy', 'Psychology', 'Data Science'],
                        'scholarships' => [
                            [
                                'name' => 'Tilburg University Excellence Scholarship (TiU Excellence)',
                                'type' => 'partial',
                                'coverage' => '€2,500 – €15,000',
                                'deadline' => 'February – March',
                                'degrees' => ['master'],
                                'link' => 'https://www.tilburguniversity.edu/education/masters-programmes/tuition-scholarships'
                            ],
                            [
                                'name' => 'NL Scholarship – Tilburg',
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
                    ],
                    [
                        'name' => 'University of Zurich (UZH)',
                        'web' => 'uzh.ch',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'Law', 'Economics', 'Philosophy', 'History', 'Linguistics', 'Biology', 'Psychology', 'Physics', 'Mathematics', 'Environmental Sciences'],
                        'scholarships' => [
                            [
                                'name' => 'Swiss Government Excellence Fellowships',
                                'type' => 'full',
                                'coverage' => 'CHF 1,920/month + tuition + insurance',
                                'deadline' => 'December',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.sbfi.admin.ch/sbfi/en/home/education/scholarships-and-grants/swiss-government-excellence-scholarships.html'
                            ],
                            [
                                'name' => 'UZH Forschungskredit',
                                'type' => 'full',
                                'coverage' => 'CHF 25,000–40,000 (research)',
                                'deadline' => 'October',
                                'degrees' => ['phd'],
                                'link' => 'https://www.research.uzh.ch/en/funding/postdoc/fkpostdoc.html'
                            ]
                        ]
                    ],
                    [
                        'name' => 'University of Basel',
                        'web' => 'unibas.ch',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'Pharmacy', 'Chemistry', 'Law', 'Philosophy', 'History', 'Economics', 'Life Sciences', 'Physics', 'Psychology'],
                        'scholarships' => [
                            [
                                'name' => 'Swiss Government Excellence Fellowships',
                                'type' => 'full',
                                'coverage' => 'CHF 1,920/month + tuition + insurance',
                                'deadline' => 'December',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.sbfi.admin.ch/sbfi/en/home/education/scholarships-and-grants/swiss-government-excellence-scholarships.html'
                            ],
                            [
                                'name' => 'University of Basel Scholarship',
                                'type' => 'partial',
                                'coverage' => 'CHF 5,000–10,000',
                                'deadline' => 'March',
                                'degrees' => ['master'],
                                'link' => 'https://www.unibas.ch/en/Studies/Grants-and-Scholarships.html'
                            ]
                        ]
                    ],
                    [
                        'name' => 'University of Geneva (UNIGE)',
                        'web' => 'unige.ch',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'International Law', 'Social Sciences', 'Economics', 'Translation & Interpretation', 'Physics', 'Chemistry', 'Environmental Science', 'Philosophy', 'Global Governance'],
                        'scholarships' => [
                            [
                                'name' => 'Swiss Government Excellence Fellowships',
                                'type' => 'full',
                                'coverage' => 'CHF 1,920/month + tuition + insurance',
                                'deadline' => 'December',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.sbfi.admin.ch/sbfi/en/home/education/scholarships-and-grants/swiss-government-excellence-scholarships.html'
                            ],
                            [
                                'name' => 'UNIGE Excellence Master Fellowships',
                                'type' => 'partial',
                                'coverage' => 'CHF 5,000–15,000',
                                'deadline' => 'January',
                                'degrees' => ['master'],
                                'link' => 'https://www.unige.ch/admissions/en/finance/'
                            ]
                        ]
                    ],
                    [
                        'name' => 'University of Bern',
                        'web' => 'unibe.ch',
                        'type' => 'Research Government',
                        'specializations' => ['Medicine', 'Pharmacy', 'Law', 'Economics', 'Philosophy', 'History', 'Earth Sciences', 'Astronomy', 'Biochemistry'],
                        'scholarships' => [
                            [
                                'name' => 'Swiss Government Excellence Fellowships',
                                'type' => 'full',
                                'coverage' => 'CHF 1,920/month + tuition + insurance',
                                'deadline' => 'December',
                                'degrees' => ['master', 'phd'],
                                'link' => 'https://www.sbfi.admin.ch/sbfi/en/home/education/scholarships-and-grants/swiss-government-excellence-scholarships.html'
                            ]
                        ]
                    ],
                    [
                        'name' => 'University of St. Gallen (HSG)',
                        'web' => 'unisg.ch',
                        'type' => 'Business Government',
                        'specializations' => ['Business Administration', 'Economics', 'Law', 'International Management', 'Finance & Banking', 'Innovation & Entrepreneurship'],
                        'scholarships' => [
                            [
                                'name' => 'HSG Excellence Scholarship',
                                'type' => 'partial',
                                'coverage' => 'CHF 8,000–15,000',
                                'deadline' => 'January',
                                'degrees' => ['master'],
                                'link' => 'https://www.unisg.ch/en/studying/financial-support/'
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
                    // Convert deadline to proper date format
                    $deadline = $this->convertDeadlineToDate($scholarshipData['deadline']);
                    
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

        $this->command->info('Complete European dataset seeded successfully!');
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
            'December 8, 2025' => '2025-12-08',
            'Varies' => '2026-12-31',
            'Varies by program' => '2026-12-31',
            'Ongoing' => '2026-12-31',
            'February – March' => '2026-02-15',
            'February – April' => '2026-03-01',
            'January 15 (annually)' => '2026-01-15',
            'February 1 (annually)' => '2026-02-01',
            'March (annually)' => '2026-03-01',
            'April (annually)' => '2026-04-01'
        ];

        return $deadlineMap[$deadline] ?? '2026-12-31';
    }
}

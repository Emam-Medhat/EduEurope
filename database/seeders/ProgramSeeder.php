<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;
use App\Models\University;
use App\Models\Degree;
use Illuminate\Support\Str;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            // Harvard Programs
            [
                'university_slug' => 'harvard-university',
                'name_en' => 'Computer Science',
                'name_ar' => 'علوم الحاسوب',
                'level' => 'Bachelor',
                'category_name' => 'Engineering',
                'language' => 'English',
                'duration' => '4 years',
                'description' => 'Harvard\'s Computer Science program combines theoretical foundations with practical applications.',
            ],
            [
                'university_slug' => 'harvard-university',
                'name_en' => 'Business Administration',
                'name_ar' => 'إدارة الأعمال',
                'level' => 'Master',
                'category_name' => 'Business',
                'language' => 'English',
                'duration' => '2 years',
                'description' => 'Harvard Business School offers a comprehensive MBA program with global perspectives.',
            ],
            [
                'university_slug' => 'harvard-university',
                'name_en' => 'Law',
                'name_ar' => 'القانون',
                'level' => 'PhD',
                'category_name' => 'Law',
                'language' => 'English',
                'duration' => '3-5 years',
                'description' => 'Harvard Law School is one of the most prestigious law programs in the world.',
            ],
            // MIT Programs
            [
                'university_slug' => 'massachusetts-institute-of-technology-mit',
                'name_en' => 'Electrical Engineering',
                'name_ar' => 'الهندسة الكهربائية',
                'level' => 'Bachelor',
                'category_name' => 'Engineering',
                'language' => 'English',
                'duration' => '4 years',
                'description' => 'MIT\'s Electrical Engineering program is renowned for cutting-edge research and innovation.',
            ],
            [
                'university_slug' => 'massachusetts-institute-of-technology-mit',
                'name_en' => 'Artificial Intelligence',
                'name_ar' => 'الذكاء الاصطناعي',
                'level' => 'Master',
                'category_name' => 'Computer Science',
                'language' => 'English',
                'duration' => '2 years',
                'description' => 'MIT\'s AI program focuses on machine learning, robotics, and intelligent systems.',
            ],
            [
                'university_slug' => 'massachusetts-institute-of-technology-mit',
                'name_en' => 'Physics',
                'name_ar' => 'الفيزياء',
                'level' => 'PhD',
                'category_name' => 'Science',
                'language' => 'English',
                'duration' => '5 years',
                'description' => 'MIT\'s Physics program offers world-class research opportunities in theoretical and experimental physics.',
            ],
            // Stanford Programs
            [
                'university_slug' => 'stanford-university',
                'name_en' => 'Medicine',
                'name_ar' => 'الطب',
                'level' => 'Doctor',
                'category_name' => 'Medicine',
                'language' => 'English',
                'duration' => '4 years',
                'description' => 'Stanford School of Medicine combines cutting-edge research with clinical excellence.',
            ],
            [
                'university_slug' => 'stanford-university',
                'name_en' => 'Psychology',
                'name_ar' => 'علم النفس',
                'level' => 'Bachelor',
                'category_name' => 'Social Sciences',
                'language' => 'English',
                'duration' => '4 years',
                'description' => 'Stanford\'s Psychology program explores human behavior and mental processes.',
            ],
            [
                'university_slug' => 'stanford-university',
                'name_en' => 'Computer Engineering',
                'name_ar' => 'هندسة الحاسوب',
                'level' => 'Master',
                'category_name' => 'Engineering',
                'language' => 'English',
                'duration' => '2 years',
                'description' => 'Stanford\'s Computer Engineering program bridges hardware and software systems.',
            ],
            // Oxford Programs
            [
                'university_slug' => 'university-of-oxford',
                'name_en' => 'Philosophy, Politics and Economics',
                'name_ar' => 'الفلسفة والسياسة والاقتصاد',
                'level' => 'Bachelor',
                'category_name' => 'Social Sciences',
                'language' => 'English',
                'duration' => '3 years',
                'description' => 'Oxford\'s PPE program is one of the most prestigious interdisciplinary programs in the world.',
            ],
            [
                'university_slug' => 'university-of-oxford',
                'name_en' => 'International Relations',
                'name_ar' => 'العلاقات الدولية',
                'level' => 'Master',
                'category_name' => 'Political Science',
                'language' => 'English',
                'duration' => '1 year',
                'description' => 'Oxford\'s International Relations program offers deep insights into global politics.',
            ],
            [
                'university_slug' => 'university-of-oxford',
                'name_en' => 'Biochemistry',
                'name_ar' => 'الكيمياء الحيوية',
                'level' => 'PhD',
                'category_name' => 'Science',
                'language' => 'English',
                'duration' => '4 years',
                'description' => 'Oxford\'s Biochemistry program combines molecular biology with chemical analysis.',
            ],
            // Caltech Programs
            [
                'university_slug' => 'california-institute-of-technology-caltech',
                'name_en' => 'Aerospace Engineering',
                'name_ar' => 'هندسة الفضاء',
                'level' => 'Bachelor',
                'category_name' => 'Engineering',
                'language' => 'English',
                'duration' => '4 years',
                'description' => 'Caltech\'s Aerospace Engineering program is at the forefront of space exploration technology.',
            ],
            [
                'university_slug' => 'california-institute-of-technology-caltech',
                'name_en' => 'Chemistry',
                'name_ar' => 'الكيمياء',
                'level' => 'PhD',
                'category_name' => 'Science',
                'language' => 'English',
                'duration' => '5 years',
                'description' => 'Caltech\'s Chemistry program offers cutting-edge research in molecular science.',
            ],
            [
                'university_slug' => 'california-institute-of-technology-caltech',
                'name_en' => 'Applied Physics',
                'name_ar' => 'الفيزياء التطبيقية',
                'level' => 'Master',
                'category_name' => 'Physics',
                'language' => 'English',
                'duration' => '2 years',
                'description' => 'Caltech\'s Applied Physics program bridges theoretical physics with practical applications.',
            ],
        ];

        foreach ($programs as $programData) {
            $university = University::where('slug', $programData['university_slug'])->first();
            $degree = Degree::where('name', $programData['level'])->first();
            
            if ($university) {
                Program::create([
                    'university_id' => $university->id,
                    'name_en' => $programData['name_en'],
                    'name_ar' => $programData['name_ar'],
                    'level' => $this->getProgramLevel($programData['level']),
                    'language' => $programData['language'],
                    'duration' => $programData['duration'],
                    'faculty_en' => $programData['category_name'],
                    'faculty_ar' => $programData['category_name'],
                ]);
            }
        }
    }

    private function getProgramLevel($level)
    {
        $levels = [
            'Bachelor' => 'BSc',
            'Master' => 'MSc',
            'PhD' => 'PhD',
            'Doctor' => 'PhD',
            'Associate' => 'Diploma',
            'Certificate' => 'Diploma',
            'Diploma' => 'Diploma',
            'Postgraduate' => 'MSc',
        ];

        return $levels[$level] ?? 'BSc';
    }
}

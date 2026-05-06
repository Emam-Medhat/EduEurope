<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Degree;

class DegreeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $degrees = [
            ['name_en' => 'Bachelor', 'name_ar' => 'بكالوريوس'],
            ['name_en' => 'Master', 'name_ar' => 'ماجستير'],
            ['name_en' => 'PhD', 'name_ar' => 'دكتوراه'],
            ['name_en' => 'Associate', 'name_ar' => 'دبلوم'],
            ['name_en' => 'Certificate', 'name_ar' => 'شهادة'],
            ['name_en' => 'Diploma', 'name_ar' => 'دبلوم متقدم'],
            ['name_en' => 'Postgraduate', 'name_ar' => 'دراسات عليا'],
        ];

        foreach ($degrees as $degree) {
            Degree::create([
                'name' => $degree['name_en'],
                'name_ar' => $degree['name_ar'],
                'slug' => strtolower(str_replace(' ', '-', $degree['name_en'])),
                'level' => $this->getLevel($degree['name_en']),
            ]);
        }
    }

    private function getLevel($name)
    {
        $levels = [
            'Bachelor' => 1,
            'Master' => 2,
            'PhD' => 3,
            'Associate' => 1,
            'Certificate' => 0,
            'Diploma' => 0,
            'Postgraduate' => 2,
        ];

        return $levels[$name] ?? 1;
    }
}

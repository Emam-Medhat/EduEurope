<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CountrySeeder::class,
            DegreeSeeder::class,
            MasterUniversitySeeder::class,
            ProgramSeeder::class,
            MasterScholarshipSeeder::class,
            
            LocalImagesSeeder::class,
            ScholarshipImagesSeeder::class,
            MoveImagesToStorageSeeder::class,
            
        ]);
    }
}

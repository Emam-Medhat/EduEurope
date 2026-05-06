<?php

namespace Database\Seeders;

use App\Models\ProgramCategory;
use Illuminate\Database\Seeder;

class ProgramCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['en' => 'Engineering', 'ar' => 'الهندسة', 'icon' => 'cog'],
            ['en' => 'Medicine & Health', 'ar' => 'الطب والعلوم الصحية', 'icon' => 'heartbeat'],
            ['en' => 'Business & Economics', 'ar' => 'الأعمال والاقتصاد', 'icon' => 'chart-bar'],
            ['en' => 'Information Technology', 'ar' => 'تكنولوجيا المعلومات', 'icon' => 'laptop-code'],
            ['en' => 'Arts & Humanities', 'ar' => 'الفنون والعلوم الإنسانية', 'icon' => 'palette'],
            ['en' => 'Natural Sciences', 'ar' => 'العلوم الطبيعية', 'icon' => 'microscope'],
            ['en' => 'Social Sciences', 'ar' => 'العلوم الاجتماعية', 'icon' => 'users'],
            ['en' => 'Law', 'ar' => 'القانون', 'icon' => 'gavel'],
        ];

        foreach ($categories as $cat) {
            ProgramCategory::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($cat['en'])],
                [
                    'name_en' => $cat['en'],
                    'name_ar' => $cat['ar'],
                    'icon' => $cat['icon'],
                ]
            );
        }
    }
}
 
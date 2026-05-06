<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\University;

class LocalImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all image files from public/image directory
        $imagePath = public_path('image');
        $imageFiles = [];
        
        if (is_dir($imagePath)) {
            $files = scandir($imagePath);
            foreach ($files as $file) {
                if (in_array(pathinfo($file, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif'])) {
                    $imageFiles[] = $file;
                }
            }
        }
        
        // Get all universities
        $universities = University::all();
        $totalUniversities = $universities->count();
        $totalImages = count($imageFiles);
        
        $this->command->info("Found {$totalImages} images for {$totalUniversities} universities");
        
        // Assign images to universities
        $updatedCount = 0;
        $imageIndex = 0;
        
        foreach ($universities as $university) {
            if ($imageIndex >= $totalImages) {
                $imageIndex = 0; // Restart from beginning if we run out of images
            }
            
            $imageFile = $imageFiles[$imageIndex];
            $imagePath = 'image/' . $imageFile;
            
            // Update university with image path
            $university->update([
                'cover_image' => $imagePath
            ]);
            
            $this->command->info("Updated: {$university->name_en} -> {$imageFile}");
            $updatedCount++;
            $imageIndex++;
        }
        
        $this->command->info("Successfully updated {$updatedCount} universities with local images");
    }
}

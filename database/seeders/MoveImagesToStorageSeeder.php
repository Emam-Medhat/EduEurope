<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\UniversityImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class MoveImagesToStorageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create storage directory if it doesn't exist
        if (!Storage::disk('public')->exists('university_images')) {
            Storage::disk('public')->makeDirectory('university_images');
        }

        $universities = University::whereNotNull('cover_image')->get();
        
        $this->command->info("Moving " . $universities->count() . " university images to storage...");

        foreach ($universities as $university) {
            $sourcePath = public_path($university->cover_image);
            
            if (file_exists($sourcePath)) {
                $filename = basename($sourcePath);
                $storagePath = 'university_images/' . $filename;
                
                // Copy file to storage
                Storage::disk('public')->put($storagePath, file_get_contents($sourcePath));
                
                // Create image record
                $image = UniversityImage::create([
                    'filename' => $filename,
                    'path' => $storagePath,
                    'mime_type' => mime_content_type($sourcePath),
                    'size' => filesize($sourcePath),
                ]);
                
                // Update university with image ID
                $university->update(['cover_image_id' => $image->id]);
                
                $this->command->info("Moved: " . $university->name_en . " -> " . $filename);
            } else {
                $this->command->warn("File not found: " . $sourcePath);
            }
        }
        
        $this->command->info("Successfully moved images to storage!");
    }
}

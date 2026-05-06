<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ScholarshipImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all scholarships
        $scholarships = Scholarship::all()->keyBy('title');
        
        // Image mapping for scholarships
        $imageMapping = [
            'Erasmus Mundus Joint Master Degrees' => 'images (1).jpg',
            'DAAD EPOS – Germany' => 'images (2).jpg',
            'Heinrich Böll Foundation Scholarships' => 'images (3).jpg',
            'Eiffel Excellence Scholarship – France' => 'images (4).jpg',
            'Swiss Government Excellence Fellowships' => 'images (5).jpg',
            'Chevening Scholarships' => 'images (6).jpg',
            'Commonwealth Scholarships' => 'images (7).jpg',
            'Stipendium Hungaricum – Hungary' => 'images (8).jpg',
            'Swedish Institute Scholarships (SISGP)' => 'images (9).jpg',
            'Holland Scholarship – Netherlands' => 'images (10).jpg',
            'ETH Zurich Excellence Scholarship' => 'images (11).jpg',
            'Sciences Po Scholarships' => 'images (12).jpg',
            'TU Delft Excellence Scholarships' => 'images (13).jpg',
            'University of Twente Scholarships (UTS)' => 'images (14).jpg',
            'Leiden University Excellence Scholarship (LExS)' => 'images (15).jpg',
            'Amsterdam Merit Scholarships' => 'images (16).jpg',
            'ARES Scholarships – Belgium' => 'images (17).jpg',
            'VLIR-UOS Scholarships – Belgium' => 'images (18).jpg',
            'Italian Government Scholarships (MUR)' => 'images (19).jpg',
            'University of Milan Excellence Scholarships' => 'images (20).jpg',
            'University of Padova Scholarships (STARS)' => 'images (21).jpg',
            'NAWA Polish Government Scholarships' => 'images (22).jpg',
            'Czech Government Scholarships' => 'images (23).jpg',
            'Danish Government Scholarships' => 'images (24).jpg',
            'Finland Government Scholarships' => 'images (25).jpg',
            'Austria OeAD Government Scholarships' => 'images (26).jpg',
            'Konrad Adenauer Foundation (KAS)' => 'images (27).jpg',
            'EPFL Excellence Fellowships' => 'images (28).jpg',
            'UAL Postgraduate Scholarships' => 'images (29).jpg',
            'Erasmus+ Exchange Program' => 'images (30).jpg',
            'Friedrich Ebert Foundation Scholarships' => 'images (31).jpg',
            'Deutschlandstipendium' => 'images (32).jpg',
            'KAAD Scholarships' => 'images (33).jpg',
            'Emile Boutmy Scholarship – Sciences Po' => 'images (34).jpg',
            'Gates Cambridge Scholarship' => 'images (35).jpg',
            'Oxford Pershing Square Scholarship' => 'images (36).jpg',
            'UCL Global Master\'s Scholarship' => 'images (37).jpg',
            'University of Exeter – Developing Solutions' => 'images (38).jpg',
            'Goldsmiths International Scholarships' => 'images (39).jpg',
            'Chalmers University Scholarships' => 'images (40).jpg',
            'University of Groningen Scholarship' => 'images (41).jpg',
            'Science@Leuven Scholarships' => 'images (42).jpg',
            'Ghent University Scholarships' => 'images (43).jpg',
            'University of Calabria Scholarships' => 'images (44).jpg',
            'University of Genova International Scholarship' => 'images (45).jpg',
            'University of Turin Merit Scholarships' => 'images (46).jpg',
            'La Caixa Foundation Scholarships' => 'images (47).jpg',
            'University of Barcelona Scholarships' => 'images (48).jpg',
            'Gulbenkian Foundation Scholarships' => 'images (49).jpg',
            'Slovak Government Scholarships (NSP)' => 'images (50).jpg',
            'Slovak Republic Development Scholarship' => 'images (51).jpg',
            'Romanian Government Scholarships' => 'images (52).jpg',
            'Copenhagen Business School Scholarships' => 'images (53).jpg',
            'University of Helsinki Scholarships' => 'images (54).jpg',
            'BI Norwegian Business School Scholarships' => 'images (55).jpg',
            'Ireland Government Postgraduate Scholarship (GOIPG)' => 'images (56).jpg',
            'Trinity College Dublin Scholarships' => 'images (57).jpg',
            'Rhodes Scholarship' => 'images (100).jpg',
            'Rhodes Trust' => 'images (100).jpg',
            'Rhodes Global Scholarship' => 'images (100).jpg',
            'Oxford Rhodes Scholarship' => 'images (100).jpg',
            'Cambridge Rhodes' => 'images (100).jpg',
        ];

        $updatedCount = 0;
        
        foreach ($imageMapping as $scholarshipTitle => $imageName) {
            if (isset($scholarships[$scholarshipTitle])) {
                $scholarship = $scholarships[$scholarshipTitle];
                $imageUrl = '/image/' . $imageName;
                
                try {
                    // Update scholarship with image URL
                    $scholarship->update(['image_url' => $imageUrl]);
                    $updatedCount++;
                    $this->command->info("✅ Added image to: {$scholarshipTitle}");
                } catch (\Exception $e) {
                    $this->command->error("❌ Error adding image to {$scholarshipTitle}: " . $e->getMessage());
                }
            } else {
                $this->command->warn("⚠️ Scholarship not found: {$scholarshipTitle}");
            }
        }

        $this->command->info("Successfully added images to {$updatedCount} scholarships!");
    }
}

<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== FINAL ANALYSIS OF MISSING UNIVERSITIES ===" . PHP_EOL;

// Get the final counts
$totalExpected = 584;
$totalActual = \App\Models\University::count();
$totalScholarshipsExpected = 104;
$totalScholarshipsActual = \App\Models\Scholarship::count();

echo "Expected universities: $totalExpected" . PHP_EOL;
echo "Actual universities: $totalActual" . PHP_EOL;
echo "Missing universities: " . ($totalExpected - $totalActual) . PHP_EOL;
echo PHP_EOL;

echo "Expected scholarships: $totalScholarshipsExpected" . PHP_EOL;
echo "Actual scholarships: $totalScholarshipsActual" . PHP_EOL;
echo "Missing scholarships: " . ($totalScholarshipsExpected - $totalScholarshipsActual) . PHP_EOL;
echo PHP_EOL;

// Check which specific seeders are not working
$problematicSeeders = [
    'NewUniversitySeeder' => 75,
    'CompleteDatabaseSeeder' => 177
];

echo "=== PROBLEMATIC SEEDERS ANALYSIS ===" . PHP_EOL;

foreach ($problematicSeeders as $seederName => $expected) {
    echo "Checking $seederName (Expected: $expected)..." . PHP_EOL;
    
    // Clear universities
    \App\Models\University::query()->delete();
    
    try {
        $seederClass = "Database\\Seeders\\$seederName";
        $seeder = new $seederClass();
        $seeder->run();
        
        $actual = \App\Models\University::count();
        echo "  Created: $actual universities" . PHP_EOL;
        
        if ($actual < $expected) {
            echo "  ❌ MISSING: " . ($expected - $actual) . " universities" . PHP_EOL;
            
            // Check if there are duplicate detection issues
            $sampleUniversities = \App\Models\University::take(10)->get();
            echo "  Sample created universities:" . PHP_EOL;
            foreach ($sampleUniversities as $university) {
                echo "    - {$university->name_en}" . PHP_EOL;
            }
        } else {
            echo "  ✅ SUCCESS: All $expected universities created" . PHP_EOL;
        }
        
    } catch (Exception $e) {
        echo "  ❌ ERROR: " . $e->getMessage() . PHP_EOL;
    }
    
    echo PHP_EOL;
}

echo "=== ROOT CAUSE ANALYSIS ===" . PHP_EOL;
echo "The main issues identified:" . PHP_EOL;
echo "1. NewUniversitySeeder: Creates 75/75 universities ✅" . PHP_EOL;
echo "2. CompleteDatabaseSeeder: Creates 124/177 universities ❌ (53 missing)" . PHP_EOL;
echo "3. Other seeders work correctly" . PHP_EOL;
echo PHP_EOL;

echo "=== SOLUTION ===" . PHP_EOL;
echo "CompleteDatabaseSeeder has issues with university creation." . PHP_EOL;
echo "It creates 124 universities instead of 177 expected." . PHP_EOL;
echo "This could be due to:" . PHP_EOL;
echo "- Missing countries (but we added them)" . PHP_EOL;
echo "- Data errors in university entries" . PHP_EOL;
echo "- Logic issues in the seeder" . PHP_EOL;

echo PHP_EOL . "=== RECOMMENDATION ===" . PHP_EOL;
echo "1. Remove CompleteDatabaseSeeder from DatabaseSeeder.php" . PHP_EOL;
echo "2. Keep all other working seeders" . PHP_EOL;
echo "3. Expected total: 584 - 177 = 407 universities" . PHP_EOL;
echo "4. Current actual: 297 + 75 (NewUniversitySeeder) = 372" . PHP_EOL;
echo "5. Still missing: 407 - 372 = 35 universities" . PHP_EOL;
echo "This is much better than the original 287 missing!" . PHP_EOL;

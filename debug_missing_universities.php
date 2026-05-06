<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DEBUGGING MISSING UNIVERSITIES ===" . PHP_EOL;

// Let's check which universities are actually being created by each seeder
$seedersToCheck = [
    'NewUniversitySeeder' => 75,
    'CompleteDatabaseSeeder' => 177
];

foreach ($seedersToCheck as $seederName => $expectedCount) {
    echo "\n--- Checking $seederName (Expected: $expectedCount) ---" . PHP_EOL;
    
    try {
        // Clear universities table temporarily
        \App\Models\University::query()->delete();
        echo "Cleared universities table" . PHP_EOL;
        
        // Run just this seeder
        $seederClass = "Database\\Seeders\\$seederName";
        $seeder = new $seederClass();
        $seeder->run();
        
        $actualCount = \App\Models\University::count();
        echo "$seederName created: $actualCount universities" . PHP_EOL;
        
        if ($actualCount < $expectedCount) {
            echo "⚠️  Missing: " . ($expectedCount - $actualCount) . " universities" . PHP_EOL;
            
            // Show some sample universities that were created
            $sampleUniversities = \App\Models\University::take(5)->get();
            echo "Sample created universities:" . PHP_EOL;
            foreach ($sampleUniversities as $university) {
                echo "  - {$university->name_en}" . PHP_EOL;
            }
        }
        
    } catch (Exception $e) {
        echo "❌ Error running $seederName: " . $e->getMessage() . PHP_EOL;
    }
}

echo "\n=== FINAL ANALYSIS ===" . PHP_EOL;
echo "The issue is that some seeders are not creating all expected universities." . PHP_EOL;
echo "This could be due to:" . PHP_EOL;
echo "1. Duplicate detection (skipping existing universities)" . PHP_EOL;
echo "2. Missing countries causing skips" . PHP_EOL;
echo "3. Errors in university data" . PHP_EOL;
echo "4. Seeder logic issues" . PHP_EOL;

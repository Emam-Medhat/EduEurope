<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== TESTING INDIVIDUAL SEEDERS ===" . PHP_EOL;

// Test each seeder individually to see which ones are failing
$seeders = [
    'NewUniversitySeeder' => 75,
    'CompleteDatabaseSeeder' => 177
];

foreach ($seeders as $seederName => $expectedCount) {
    echo "\n--- Testing $seederName (Expected: $expectedCount) ---" . PHP_EOL;
    
    // Clear universities table
    \App\Models\University::query()->delete();
    
    try {
        $seederClass = "Database\\Seeders\\$seederName";
        $seeder = new $seederClass();
        $seeder->run();
        
        $actualCount = \App\Models\University::count();
        echo "$seederName created: $actualCount universities" . PHP_EOL;
        
        if ($actualCount < $expectedCount) {
            echo "⚠️  Missing: " . ($expectedCount - $actualCount) . " universities" . PHP_EOL;
            
            // Check for errors or skipped universities
            $universities = \App\Models\University::all();
            echo "Universities actually created:" . PHP_EOL;
            foreach ($universities as $university) {
                echo "  - {$university->name_en}" . PHP_EOL;
            }
        }
        
    } catch (Exception $e) {
        echo "❌ Error running $seederName: " . $e->getMessage() . PHP_EOL;
        
        // Show the error details
        echo "Error details: " . $e->getTraceAsString() . PHP_EOL;
    }
}

echo "\n=== CHECKING FOR DUPLICATE DETECTION ===" . PHP_EOL;

// Test with duplicate detection enabled
echo "\n--- Testing with existing universities ---" . PHP_EOL;

// First, run a seeder to create some universities
\App\Models\University::query()->delete();
$testSeeder = new \Database\Seeders\NewUniversitySeeder();
$testSeeder->run();
$initialCount = \App\Models\University::count();
echo "Initial creation: $initialCount universities" . PHP_EOL;

// Now try to run the same seeder again
try {
    $testSeeder->run();
    $finalCount = \App\Models\University::count();
    echo "After second run: $finalCount universities" . PHP_EOL;
    
    if ($finalCount == $initialCount) {
        echo "✅ Duplicate detection is working correctly" . PHP_EOL;
    } else {
        echo "⚠️  Duplicate detection may not be working" . PHP_EOL;
    }
} catch (Exception $e) {
    echo "❌ Error on second run: " . $e->getMessage() . PHP_EOL;
}

<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ANALYZING SEEDER FILES ===" . PHP_EOL;

$seederFiles = [
    'UniversitySeeder.php',
    'ComprehensiveUSUniversitiesSeeder.php', 
    'ComprehensiveEuropeanUniversitiesSeeder.php',
    'TopEuropeanUniversitiesSeeder.php',
    'GlobalUniversitiesSeeder.php',
    'TopUSUniversitiesSeeder.php',
    'NewUniversitySeeder.php',
    'CompleteDatabaseSeeder.php'
];

$totalUniversities = 0;

foreach ($seederFiles as $file) {
    $filePath = __DIR__ . '/database/seeders/' . $file;
    if (file_exists($filePath)) {
        $content = file_get_contents($filePath);
        $matches = [];
        preg_match_all("/'name_en'\s*=>\s*'([^']+)'/", $content, $matches);
        $count = count($matches[1]);
        echo "$file: $count universities" . PHP_EOL;
        $totalUniversities += $count;
        
        // Show first 5 universities as sample
        if ($count > 0) {
            echo "  Sample: " . implode(', ', array_slice($matches[1], 0, 5)) . PHP_EOL;
        }
        echo PHP_EOL;
    } else {
        echo "$file: FILE NOT FOUND" . PHP_EOL . PHP_EOL;
    }
}

echo "=== SUMMARY ===" . PHP_EOL;
echo "Total universities found in seeder files: $totalUniversities" . PHP_EOL;
echo "Actual universities in database: " . \App\Models\University::count() . PHP_EOL;
echo "Difference: " . ($totalUniversities - \App\Models\University::count()) . PHP_EOL;

echo PHP_EOL . "=== SCHOLARSHIP ANALYSIS ===" . PHP_EOL;

$scholarshipFiles = [
    'NewScholarshipSeeder.php',
    'ComprehensiveScholarshipsSeeder.php', 
    'InternationalScholarshipsSeeder.php',
    'CompleteDatabaseSeeder.php'
];

$totalScholarships = 0;

foreach ($scholarshipFiles as $file) {
    $filePath = __DIR__ . '/database/seeders/' . $file;
    if (file_exists($filePath)) {
        $content = file_get_contents($filePath);
        $matches = [];
        preg_match_all("/'title'\s*=>\s*'([^']+)'/", $content, $matches);
        $count = count($matches[1]);
        echo "$file: $count scholarships" . PHP_EOL;
        $totalScholarships += $count;
        
        // Show first 3 scholarships as sample
        if ($count > 0) {
            echo "  Sample: " . implode(', ', array_slice($matches[1], 0, 3)) . PHP_EOL;
        }
        echo PHP_EOL;
    } else {
        echo "$file: FILE NOT FOUND" . PHP_EOL . PHP_EOL;
    }
}

echo "=== SCHOLARSHIP SUMMARY ===" . PHP_EOL;
echo "Total scholarships found in seeder files: $totalScholarships" . PHP_EOL;
echo "Actual scholarships in database: " . \App\Models\Scholarship::count() . PHP_EOL;
echo "Difference: " . ($totalScholarships - \App\Models\Scholarship::count()) . PHP_EOL;

echo PHP_EOL . "=== DATABASE SEEDER ANALYSIS ===" . PHP_EOL;
$dbSeederPath = __DIR__ . '/database/seeders/DatabaseSeeder.php';
if (file_exists($dbSeederPath)) {
    $content = file_get_contents($dbSeederPath);
    preg_match_all("/([A-Za-z]+Seeder::class)/", $content, $matches);
    echo "Seeders being called in DatabaseSeeder.php:" . PHP_EOL;
    foreach ($matches[1] as $seeder) {
        echo "  - $seeder" . PHP_EOL;
    }
}

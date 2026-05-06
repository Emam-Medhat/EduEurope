<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== CHECKING SEEDER EXECUTION STATUS ===" . PHP_EOL;

// Check which seeders actually ran and what they added
$seeders = [
    'UniversitySeeder' => 10,
    'ComprehensiveUSUniversitiesSeeder' => 47,
    'ComprehensiveEuropeanUniversitiesSeeder' => 53,
    'TopEuropeanUniversitiesSeeder' => 61,
    'GlobalUniversitiesSeeder' => 108,
    'TopUSUniversitiesSeeder' => 53,
    'NewUniversitySeeder' => 75,
    'CompleteDatabaseSeeder' => 177
];

echo "Expected vs Actual counts:" . PHP_EOL;
$totalExpected = 0;
$totalActual = \App\Models\University::count();

foreach ($seeders as $seeder => $expected) {
    echo "$seeder: Expected $expected, " . PHP_EOL;
    $totalExpected += $expected;
}

echo "\nTotal expected: $totalExpected" . PHP_EOL;
echo "Total actual: $totalActual" . PHP_EOL;
echo "Missing: " . ($totalExpected - $totalActual) . PHP_EOL;

echo "\n=== CHECKING FOR SKIPPED UNIVERSITIES ===" . PHP_EOL;

// Let's check what happens when we try to run individual seeders
echo "Testing individual seeder execution..." . PHP_EOL;

// Test NewUniversitySeeder
echo "\n--- Testing NewUniversitySeeder ---" . PHP_EOL;
try {
    $seeder = new \Database\Seeders\NewUniversitySeeder();
    echo "NewUniversitySeeder instantiated successfully" . PHP_EOL;
    
    // Check if it has universities that might be duplicates
    $reflection = new ReflectionClass($seeder);
    $method = $reflection->getMethod('run');
    echo "NewUniversitySeeder has run method" . PHP_EOL;
} catch (Exception $e) {
    echo "Error with NewUniversitySeeder: " . $e->getMessage() . PHP_EOL;
}

// Test CompleteDatabaseSeeder
echo "\n--- Testing CompleteDatabaseSeeder ---" . PHP_EOL;
try {
    $seeder = new \Database\Seeders\CompleteDatabaseSeeder();
    echo "CompleteDatabaseSeeder instantiated successfully" . PHP_EOL;
} catch (Exception $e) {
    echo "Error with CompleteDatabaseSeeder: " . $e->getMessage() . PHP_EOL;
}

echo "\n=== CHECKING FOR COUNTRY ISSUES ===" . PHP_EOL;

// Check if all countries exist
$countriesInSeeders = ['Germany', 'United Kingdom', 'France', 'Netherlands', 'Switzerland', 'Sweden', 'Norway', 'Denmark', 'Finland', 'Austria', 'Belgium', 'Spain', 'Italy', 'Portugal', 'Poland', 'Czech Republic', 'Hungary', 'Romania', 'Russia', 'Ukraine', 'Belarus', 'Kazakhstan', 'Azerbaijan', 'Georgia', 'Armenia', 'Moldova', 'Greece', 'Ireland', 'Luxembourg', 'Slovenia', 'Slovakia', 'Croatia', 'Serbia', 'Bulgaria', 'Latvia', 'Lithuania', 'Estonia', 'Cyprus', 'Malta', 'Iceland', 'Albania', 'Bosnia and Herzegovina', 'North Macedonia', 'Montenegro', 'Turkey', 'China'];

foreach ($countriesInSeeders as $country) {
    $exists = \App\Models\Country::where('name_en', $country)->exists();
    if (!$exists) {
        echo "Missing country: $country" . PHP_EOL;
    }
}

echo "\nCountries check completed." . PHP_EOL;

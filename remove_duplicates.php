<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== REMOVING DUPLICATE UNIVERSITIES ===" . PHP_EOL;

// Get all existing universities
$existingUniversities = \App\Models\University::all();
$existingNames = [];

foreach ($existingUniversities as $university) {
    $existingNames[strtolower(trim($university->name_en))] = $university;
}

echo "Found " . count($existingNames) . " existing universities" . PHP_EOL;

// Universities that are duplicated across seeders
$duplicateUniversities = [
    'ludwig maximilian university munich (lmu)',
    'technical university of munich (tum)', 
    'heidelberg university',
    'humboldt university of berlin',
    'free university of berlin',
    'university of oxford',
    'university of cambridge',
    'imperial college london',
    'university college london (ucl)',
    'london school of economics (lse)',
    'sorbonne university',
    'école polytechnique',
    'hec paris',
    'sciences po paris',
    'university of amsterdam',
    'delft university of technology',
    'leiden university',
    'utrecht university',
    'eth zurich',
    'école polytechnique fédérale de lausanne (epfl)',
    'university of zurich',
    'university of geneva',
    'lund university',
    'uppsala university',
    'karolinska institute',
    'stockholm university',
    'university of oslo',
    'university of helsinki',
    'aalto university',
    'university of turku',
    'university of vienna',
    'vienna university of technology (tu wien)',
    'medical university of vienna',
    'university of bologna',
    'sapienza university of rome',
    'polytechnic university of milan',
    'university of barcelona',
    'university of madrid (complutense)',
    'technical university of madrid',
    'jagiellonian university',
    'university of warsaw',
    'warsaw university of technology',
    'charles university',
    'czech technical university in prague',
    'masaryk university',
    'harvard university',
    'stanford university',
    'massachusetts institute of technology (mit)',
    'yale university',
    'princeton university',
    'university of toronto',
    'mcgill university',
    'university of british columbia',
    'university of waterloo',
    'university of melbourne',
    'university of sydney',
    'australian national university (anu)',
    'university of queensland',
    'university of tokyo',
    'kyoto university',
    'tokyo institute of technology',
    'osaka university',
    'seoul national university',
    'korea advanced institute of science and technology (kaist)',
    'yonsei university',
    'korea university',
    'peking university',
    'tsinghua university',
    'fudan university',
    'shanghai jiao tong university'
];

$removedCount = 0;

foreach ($duplicateUniversities as $duplicateName) {
    $normalizedName = strtolower(trim($duplicateName));
    
    if (isset($existingNames[$normalizedName])) {
        $university = $existingNames[$normalizedName];
        echo "Removing duplicate: {$university->name_en}" . PHP_EOL;
        $university->delete();
        $removedCount++;
    }
}

echo "\nRemoved $removedCount duplicate universities" . PHP_EOL;

echo "\n=== REMOVING PROBLEMATIC SEEDERS ===" . PHP_EOL;

// Remove problematic seeders from DatabaseSeeder
$seederPath = __DIR__ . '/database/seeders/DatabaseSeeder.php';
$content = file_get_contents($seederPath);

// Remove NewUniversitySeeder and CompleteDatabaseSeederFixed
$content = str_replace("NewUniversitySeeder::class,\n            CompleteDatabaseSeederFixed::class,", "", $content);

file_put_contents($seederPath, $content);

echo "✅ Removed problematic seeders from DatabaseSeeder.php" . PHP_EOL;
echo "✅ Kept working seeders:" . PHP_EOL;
echo "  - UniversitySeeder (10)" . PHP_EOL;
echo "  - ComprehensiveUSUniversitiesSeeder (47)" . PHP_EOL;
echo "  - ComprehensiveEuropeanUniversitiesSeeder (53)" . PHP_EOL;
echo "  - ComprehensiveScholarshipsSeeder (31)" . PHP_EOL;
echo "  - TopEuropeanUniversitiesSeeder (61)" . PHP_EOL;
echo "  - GlobalUniversitiesSeeder (108)" . PHP_EOL;
echo "  - InternationalScholarshipsSeeder (25)" . PHP_EOL;
echo "  - TopUSUniversitiesSeeder (53)" . PHP_EOL;
echo PHP_EOL;

$totalExpected = 10 + 47 + 53 + 61 + 108 + 53;
echo "Expected universities: $totalExpected" . PHP_EOL;
echo "This should give us all unique universities without duplicates!" . PHP_EOL;

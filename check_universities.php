<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== UNIVERSITY COUNT CHECK ===\n\n";

// Check current universities
$totalUnis = \App\Models\University::count();
echo "Current universities in database: {$totalUnis}\n";

// Check if there are more in old backups or other tables
echo "\n=== CHECKING FOR OLD DATA ===\n";

// Check if there are SQL files with more data
$sqlFiles = glob(__DIR__ . '/*.sql');
echo "SQL files found: " . count($sqlFiles) . "\n";
foreach ($sqlFiles as $file) {
    echo "- " . basename($file) . "\n";
}

// Check if there are backup files
$backupFiles = glob(__DIR__ . '/database/backup/*.sql');
echo "\nBackup SQL files: " . count($backupFiles) . "\n";
foreach ($backupFiles as $file) {
    echo "- " . basename($file) . "\n";
}

// Check if there are old seeders with more data
$seeders = glob(__DIR__ . '/database/seeders/*Seeder.php');
echo "\nSeeder files: " . count($seeders) . "\n";
foreach ($seeders as $file) {
    echo "- " . basename($file) . "\n";
}

// Check UniversitySeeder content
echo "\n=== CHECKING UniversitySeeder ===\n";
$seederPath = __DIR__ . '/database/seeders/UniversitySeeder.php';
if (file_exists($seederPath)) {
    $content = file_get_contents($seederPath);
    preg_match_all("/'name_en' => '([^']+)'/", $content, $matches);
    echo "Universities in UniversitySeeder: " . count($matches[1]) . "\n";
    echo "First few: " . implode(', ', array_slice($matches[1], 0, 5)) . "\n";
}

// Check if there's a migration that adds more universities
echo "\n=== CHECKING MIGRATIONS ===\n";
$migrationFiles = glob(__DIR__ . '/database/migrations/*universities*.php');
foreach ($migrationFiles as $file) {
    echo "Migration: " . basename($file) . "\n";
    $content = file_get_contents($file);
    if (strpos($content, 'insert') !== false) {
        echo "  Contains insert statements\n";
    }
}

// Check if there's a CSV or JSON file with university data
echo "\n=== CHECKING DATA FILES ===\n";
$dataFiles = array_merge(
    glob(__DIR__ . '/*.csv'),
    glob(__DIR__ . '/*.json'),
    glob(__DIR__ . '/database/*.csv'),
    glob(__DIR__ . '/database/*.json')
);
echo "Data files found: " . count($dataFiles) . "\n";
foreach ($dataFiles as $file) {
    echo "- " . basename($file) . "\n";
}

echo "\n=== RECOMMENDATION ===\n";
echo "If you had 416 universities before, they might be in:\n";
echo "1. A backup SQL file\n";
echo "2. A different database\n";
echo "3. An old seeder that was replaced\n";
echo "4. A CSV/JSON import file\n";
echo "\nCurrent setup only has 10 sample universities.\n";
echo "Would you like me to:\n";
echo "1. Create a more comprehensive seeder with 416+ universities?\n";
echo "2. Look for backup files to restore?\n";
echo "3. Check if there's a different database connection?\n";

echo "\n=== DONE ===\n";

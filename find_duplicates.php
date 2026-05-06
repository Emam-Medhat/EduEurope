<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== FINDING ALL UNIVERSITY DUPLICATES ===" . PHP_EOL;

// Get all universities from database
$universities = \App\Models\University::all();

$universityNames = [];
$duplicates = [];

foreach ($universities as $university) {
    $name = strtolower(trim($university->name_en));
    if (isset($universityNames[$name])) {
        $duplicates[$name][] = $university;
    } else {
        $universityNames[$name] = $university;
    }
}

echo "Found " . count($duplicates) . " duplicate groups:" . PHP_EOL;

foreach ($duplicates as $name => $group) {
    echo "\nDuplicate group: '$name'" . PHP_EOL;
    foreach ($group as $university) {
        echo "  - ID: {$university->id}, Name: {$university->name_en}, Slug: {$university->slug}" . PHP_EOL;
    }
}

echo "\n=== CHECKING SLUG DUPLICATES ===" . PHP_EOL;

$slugs = [];
$slugDuplicates = [];

foreach ($universities as $university) {
    $slug = strtolower(trim($university->slug));
    if (isset($slugs[$slug])) {
        $slugDuplicates[$slug][] = $university;
    } else {
        $slugs[$slug] = $university;
    }
}

echo "Found " . count($slugDuplicates) . " slug duplicate groups:" . PHP_EOL;

foreach ($slugDuplicates as $slug => $group) {
    echo "\nSlug duplicate group: '$slug'" . PHP_EOL;
    foreach ($group as $university) {
        echo "  - ID: {$university->id}, Name: {$university->name_en}" . PHP_EOL;
    }
}

echo "\n=== SUMMARY ===" . PHP_EOL;
echo "Total universities: " . count($universities) . PHP_EOL;
echo "Unique names: " . count($universityNames) . PHP_EOL;
echo "Unique slugs: " . count($slugs) . PHP_EOL;
echo "Name duplicates: " . count($duplicates) . PHP_EOL;
echo "Slug duplicates: " . count($slugDuplicates) . PHP_EOL;

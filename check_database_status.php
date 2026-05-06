<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DATABASE STATUS CHECK ===\n\n";

echo "📊 Total Counts:\n";
echo "Countries: " . \App\Models\Country::count() . "\n";
echo "Universities: " . \App\Models\University::count() . "\n";
echo "Scholarships: " . \App\Models\Scholarship::count() . "\n";
echo "Degrees: " . \App\Models\Degree::count() . "\n";
echo "Programs: " . \App\Models\Program::count() . "\n";

echo "\n📊 Universities by Country:\n";
$universitiesByCountry = \App\Models\University::select('countries.name_en', \DB::raw('COUNT(*) as count'))
    ->join('countries', 'universities.country_id', '=', 'countries.id')
    ->groupBy('countries.name_en')
    ->orderBy('count', 'DESC')
    ->get();

foreach ($universitiesByCountry as $item) {
    echo "  {$item->name_en}: {$item->count}\n";
}

echo "\n📊 Scholarships by Country:\n";
$scholarshipsByCountry = \App\Models\Scholarship::select('countries.name_en', \DB::raw('COUNT(*) as count'))
    ->join('countries', 'scholarships.country_id', '=', 'countries.id')
    ->groupBy('countries.name_en')
    ->orderBy('count', 'DESC')
    ->get();

foreach ($scholarshipsByCountry as $item) {
    echo "  {$item->name_en}: {$item->count}\n";
}

echo "\n=== CHECK COMPLETE ===\n";

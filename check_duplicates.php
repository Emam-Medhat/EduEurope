<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Total universities in database: " . \App\Models\University::count() . PHP_EOL;
echo "Checking for duplicates..." . PHP_EOL;

$duplicates = \App\Models\University::select('name_en', \DB::raw('COUNT(*) as count'))
    ->groupBy('name_en')
    ->having('count', '>', 1)
    ->get();

foreach($duplicates as $dup) {
    echo "Duplicate: " . $dup->name_en . " (" . $dup->count . " times)" . PHP_EOL;
}

echo PHP_EOL . "Checking slug duplicates..." . PHP_EOL;

$slugDuplicates = \App\Models\University::select('slug', \DB::raw('COUNT(*) as count'))
    ->groupBy('slug')
    ->having('count', '>', 1)
    ->get();

foreach($slugDuplicates as $dup) {
    echo "Slug Duplicate: " . $dup->slug . " (" . $dup->count . " times)" . PHP_EOL;
}

echo PHP_EOL . "Total unique university names: " . \App\Models\University::distinct('name_en')->count() . PHP_EOL;
echo "Total unique slugs: " . \App\Models\University::distinct('slug')->count() . PHP_EOL;

<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== UNIVERSITY COUNT AFTER COMPREHENSIVE SEED ===\n\n";

$totalUnis = \App\Models\University::count();
echo "Total universities now: {$totalUnis}\n";

$germany = \App\Models\Country::where('code', 'DE')->first();
if ($germany) {
    $germanUnis = \App\Models\University::where('country_id', $germany->id)->count();
    echo "German universities: {$germanUnis}\n";
}

$otherUnis = \App\Models\University::whereHas('country', function($q) {
    $q->where('code', '!=', 'DE');
})->count();
echo "Other countries' universities: {$otherUnis}\n";

echo "\n=== TOP 10 UNIVERSITIES ===\n";
$topUnis = \App\Models\University::with('country')->orderBy('id')->take(10)->get();
foreach ($topUnis as $uni) {
    echo "- {$uni->name_en} ({$uni->country->name_en})\n";
}

echo "\n=== GERMAN UNIVERSITIES SAMPLE ===\n";
$germanUnis = \App\Models\University::with('country')->where('country_id', $germany->id)->take(5)->get();
foreach ($germanUnis as $uni) {
    echo "- {$uni->name_en} in {$uni->city}\n";
}

echo "\n=== TOTAL NEEDED FOR 416 ===\n";
$needed = 416 - $totalUnis;
echo "Still need: {$needed} more universities to reach 416\n";

echo "\n=== DONE ===\n";

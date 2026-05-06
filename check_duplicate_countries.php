<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== CHECKING FOR DUPLICATE COUNTRIES ===\n\n";

$countries = \App\Models\Country::orderBy('name_en')->get();
$countryMap = [];
$duplicates = [];

foreach ($countries as $country) {
    $key = strtolower(trim($country->name_en));
    if (isset($countryMap[$key])) {
        $duplicates[] = [
            'original' => $countryMap[$key],
            'duplicate' => $country
        ];
        echo "🔴 Duplicate found: {$country->name_en} (ID: {$country->id}) - Original ID: {$countryMap[$key]->id}\n";
    } else {
        $countryMap[$key] = $country;
    }
}

echo "\n📊 Summary:\n";
echo "Total countries: {$countries->count()}\n";
echo "Unique countries: " . count($countryMap) . "\n";
echo "Duplicates found: " . count($duplicates) . "\n";

if (count($duplicates) > 0) {
    echo "\n🔴 Duplicate Details:\n";
    foreach ($duplicates as $dup) {
        echo "- {$dup['duplicate']->name_en} (ID: {$dup['duplicate']->id}) duplicates {$dup['original']->name_en} (ID: {$dup['original']->id})\n";
    }
}

echo "\n=== DUPLICATE CHECK COMPLETE ===\n";

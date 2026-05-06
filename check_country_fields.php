<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== CHECKING COUNTRY TABLE STRUCTURE ===" . PHP_EOL;

// Get a sample country to see what fields are required
$sampleCountry = \App\Models\Country::first();
if ($sampleCountry) {
    echo "Sample country found: " . $sampleCountry->name_en . PHP_EOL;
    echo "Country attributes:" . PHP_EOL;
    foreach ($sampleCountry->getAttributes() as $key => $value) {
        echo "  $key: " . (is_null($value) ? 'NULL' : $value) . PHP_EOL;
    }
} else {
    echo "No countries found" . PHP_EOL;
}

echo "\n=== TRYING TO ADD ONE COUNTRY MANUALLY ===" . PHP_EOL;

try {
    $country = \App\Models\Country::create([
        'name_en' => 'Portugal',
        'name_ar' => 'البرتغال',
        'code' => 'PT',
        'region' => 'Europe',
        'tuition_currency' => 'EUR',
        'is_active' => true,
        'is_featured' => false,
        'status' => 'published'
    ]);
    echo "✅ Successfully added Portugal" . PHP_EOL;
} catch (Exception $e) {
    echo "❌ Error adding Portugal: " . $e->getMessage() . PHP_EOL;
}

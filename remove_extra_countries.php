<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Country;

// Countries to keep (those with scholarships)
$countriesToKeep = [
    'United Kingdom',
    'Germany', 
    'France',
    'Netherlands',
    'Switzerland',
    'Sweden',
    'Norway',
    'Denmark',
    'Finland',
    'Italy',
    'Spain',
    'Austria',
    'Belgium',
    'Ireland',
    'Portugal',
    'Poland',
    'Czech Republic',
    'Hungary',
    'Greece',
    'Romania',
    'Bulgaria',
    'Croatia',
    'Slovenia',
    'Slovakia',
    'Estonia',
    'Lithuania',
    'Malta'
];

echo "Starting cleanup of extra countries...\n";
echo "Keeping " . count($countriesToKeep) . " countries with scholarships\n";

// Get all countries
$allCountries = Country::all();
$totalCountries = $allCountries->count();
echo "Total countries in database: $totalCountries\n";

// Delete countries not in the keep list
$deletedCount = 0;
foreach ($allCountries as $country) {
    if (!in_array($country->name_en, $countriesToKeep)) {
        echo "Deleting: {$country->name_en}\n";
        $country->delete();
        $deletedCount++;
    }
}

$remainingCount = Country::count();
echo "\nCleanup completed:\n";
echo "- Deleted countries: $deletedCount\n";
echo "- Remaining countries: $remainingCount\n";
echo "- Expected remaining: " . count($countriesToKeep) . "\n";

// Verify the remaining countries
echo "\nRemaining countries:\n";
$remainingCountries = Country::orderBy('name_en')->get();
foreach ($remainingCountries as $country) {
    echo "- {$country->name_en}\n";
}

echo "\n✅ Countries cleanup completed successfully!\n";

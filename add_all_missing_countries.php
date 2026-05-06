<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ADDING ALL MISSING COUNTRIES ===" . PHP_EOL;

$missingCountries = [
    'Belarus' => 'بيلاروسيا',
    'Kazakhstan' => 'كازاخستان',
    'Azerbaijan' => 'أذربيجان',
    'Georgia' => 'جورجيا',
    'Armenia' => 'أرمينيا',
    'Moldova' => 'مولدوفا',
    'Ireland' => 'أيرلندا',
    'Albania' => 'ألبانيا',
    'Bosnia and Herzegovina' => 'البوسنة والهرسك',
    'North Macedonia' => 'مقدونيا الشمالية',
    'Montenegro' => 'الجبل الأسود'
];

foreach ($missingCountries as $nameEn => $nameAr) {
    $exists = \App\Models\Country::where('name_en', $nameEn)->exists();
    if (!$exists) {
        try {
            $country = \App\Models\Country::create([
                'name_en' => $nameEn,
                'name_ar' => $nameAr,
                'code' => strtoupper(substr($nameEn, 0, 2)),
                'region' => 'Europe',
                'tuition_currency' => '€',
                'is_active' => true,
                'is_featured' => false,
                'status' => 'published'
            ]);
            echo "✅ Added country: $nameEn" . PHP_EOL;
        } catch (Exception $e) {
            echo "❌ Error adding $nameEn: " . $e->getMessage() . PHP_EOL;
        }
    } else {
        echo "⚠️  Country already exists: $nameEn" . PHP_EOL;
    }
}

echo "\nCountries addition completed!" . PHP_EOL;

<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ADDING MISSING COUNTRIES ===" . PHP_EOL;

$missingCountries = [
    'Portugal' => 'البرتغال',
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
        $country = \App\Models\Country::create([
            'name_en' => $nameEn,
            'name_ar' => $nameAr,
            'code' => strtoupper(substr($nameEn, 0, 2)),
            'region' => 'Europe', // Add required region field
            'is_active' => true,
            'is_featured' => false,
            'status' => 'published'
        ]);
        echo "✅ Added country: $nameEn" . PHP_EOL;
    } else {
        echo "⚠️  Country already exists: $nameEn" . PHP_EOL;
    }
}

echo "\nCountries added successfully!" . PHP_EOL;

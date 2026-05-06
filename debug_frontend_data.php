<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DEBUGGING FRONTEND DATA ISSUES ===\n\n";

// Check API responses
echo "1. Checking Countries API:\n";
$countries = \App\Models\Country::active()->get();
echo "Total countries in DB: " . $countries->count() . "\n";
echo "Sample country: " . $countries->first()->name_en . " (ID: " . $countries->first()->id . ")\n\n";

echo "2. Checking Universities API:\n";
$universities = \App\Models\University::where('status', 'published')->where('is_active', true)->get();
echo "Total universities in DB: " . $universities->count() . "\n";
echo "Sample university: " . $universities->first()->name_en . " (ID: " . $universities->first()->id . ")\n\n";

echo "3. Checking Scholarships API:\n";
$scholarships = \App\Models\Scholarship::where('status', 'published')->get();
echo "Total scholarships in DB: " . $scholarships->count() . "\n";
echo "Sample scholarship: " . $scholarships->first()->title . " (ID: " . $scholarships->first()->id . ")\n\n";

echo "4. Checking API Endpoints:\n";
echo "Countries endpoint: http://localhost:8000/api/v1/countries\n";
echo "Universities endpoint: http://localhost:8000/api/v1/universities\n";
echo "Scholarships endpoint: http://localhost:8000/api/v1/scholarships\n\n";

echo "5. Frontend API Base URL:\n";
echo "Configured API Base: " . (getenv('NUXT_PUBLIC_API_BASE') ?: 'http://localhost:8000/api/v1') . "\n\n";

echo "=== DEBUG COMPLETE ===\n";

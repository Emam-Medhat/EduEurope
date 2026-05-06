<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DEBUGGING TRANSLATION ERROR ===" . PHP_EOL;

// Test the translation function
echo "Testing translation function..." . PHP_EOL;

try {
    // Test with a key that exists
    $result1 = \App\Helpers\TranslationHelper::translate('home.title');
    echo "Test 1 (home.title): $result1" . PHP_EOL;
    
    // Test with a nested key that exists
    $result2 = \App\Helpers\TranslationHelper::translate('home.stats.institutions');
    echo "Test 2 (home.stats.institutions): $result2" . PHP_EOL;
    
    // Test with a key that doesn't exist
    $result3 = \App\Helpers\TranslationHelper::translate('nonexistent.key');
    echo "Test 3 (nonexistent.key): $result3" . PHP_EOL;
    
    // Check if Arabic translations are loaded
    $arTranslations = \App\Helpers\TranslationHelper::getTranslations('ar');
    echo "Arabic translations loaded: " . (empty($arTranslations) ? 'No' : 'Yes') . PHP_EOL;
    
    if (!empty($arTranslations)) {
        echo "Sample Arabic translations:" . PHP_EOL;
        $sampleKeys = ['home.title', 'home.subtitle', 'home.description'];
        foreach ($sampleKeys as $key) {
            $value = \App\Helpers\TranslationHelper::translate($key, 'ar');
            echo "  $key: $value" . PHP_EOL;
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    echo "Trace: " . $e->getTraceAsString() . PHP_EOL;
}

echo PHP_EOL;
echo "=== CHECKING ARABIC TRANSLATION FILE ===" . PHP_EOL;

// Check the Arabic translation file
$arPath = __DIR__ . '/lang/ar.json';
if (file_exists($arPath)) {
    $content = file_get_contents($arPath);
    $data = json_decode($content, true);
    
    if (isset($data['home']['title'])) {
        echo "Arabic file has home.title: " . $data['home']['title'] . PHP_EOL;
    } else {
        echo "Arabic file missing home.title key" . PHP_EOL;
    }
    
    if (isset($data['home']['stats']['institutions'])) {
        echo "Arabic file has home.stats.institutions: " . $data['home']['stats']['institutions'] . PHP_EOL;
    } else {
        echo "Arabic file missing home.stats.institutions key" . PHP_EOL;
    }
} else {
    echo "Arabic translation file not found!" . PHP_EOL;
}

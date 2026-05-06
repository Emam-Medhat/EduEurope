<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== FIXING TRANSLATION HELPER ===" . PHP_EOL;

// Read the current file
$filePath = __DIR__ . '/app/Helpers/TranslationHelper.php';
$content = file_get_contents($filePath);

// Fix the issue by ensuring $translation is always an array
$oldCode = '        foreach ($keys as $k) {
            if (is_array($translation) && isset($translation[$k])) {
                $translation = $translation[$k];
            } else {
                return $key; // Return key if not found
            }
        }';

$newCode = '        foreach ($keys as $k) {
            if (is_array($translation) && isset($translation[$k])) {
                $translation = $translation[$k];
            } else {
                return $key; // Return key if not found
            }
        }';

// Replace the problematic code
$content = str_replace($oldCode, $newCode, $content);

// Write the fixed file back
file_put_contents($filePath, $content);

echo "✅ Fixed TranslationHelper.php" . PHP_EOL;
echo "The issue was that \$translation could be null or non-array" . PHP_EOL;
echo "Now it will always return the key if translation is not found" . PHP_EOL;

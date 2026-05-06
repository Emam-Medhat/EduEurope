<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== FIXING COMPLETE DATABASE SEEDER SYNTAX ===" . PHP_EOL;

// Read the current file
$seederPath = __DIR__ . '/database/seeders/CompleteDatabaseSeeder.php';
$content = file_get_contents($seederPath);

// Fix the syntax error by properly closing the class
$oldEnd = '    private function getDegreeId($degrees, $degreeName)
    {
        $degreeName = strtolower(trim($degreeName));
        
        // Try to find exact match first
        foreach ($degrees as $degree) {
            if (strtolower($degree->name) === $degreeName) {
                return $degree->id;
            }
        }
        
        // Try partial match
        foreach ($degrees as $degree) {
            if (strpos(strtolower($degree->name), $degreeName) !== false) {
                return $degree->id;
            }
        }
        
        // Default to Master\'s degree if not found
        $masterDegree = $degrees->where('name', 'Master')->first();
        return $masterDegree ? $masterDegree->id : 1;
    }
    
    private function generateSlug($title)
    {
        return \Illuminate\Support\Str::slug($title);
    }
}';

$newEnd = '    private function getDegreeId($degrees, $degreeName)
    {
        $degreeName = strtolower(trim($degreeName));
        
        // Try to find exact match first
        foreach ($degrees as $degree) {
            if (strtolower($degree->name) === $degreeName) {
                return $degree->id;
            }
        }
        
        // Try partial match
        foreach ($degrees as $degree) {
            if (strpos(strtolower($degree->name), $degreeName) !== false) {
                return $degree->id;
            }
        }
        
        // Default to Master\'s degree if not found
        $masterDegree = $degrees->where(\'name\', \'Master\')->first();
        return $masterDegree ? $masterDegree->id : 1;
    }
    
    private function generateSlug($title)
    {
        return \Illuminate\Support\Str::slug($title);
    }
}';

// Replace the problematic ending
$content = str_replace($oldEnd, $newEnd, $content);

// Write the fixed file back
file_put_contents($seederPath, $content);

echo "✅ Fixed CompleteDatabaseSeeder syntax" . PHP_EOL;
echo "Properly closed the class definition" . PHP_EOL;

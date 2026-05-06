<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== FIXING COMPLETE DATABASE SEEDER ===" . PHP_EOL;

// Read the CompleteDatabaseSeeder file
$seederPath = __DIR__ . '/database/seeders/CompleteDatabaseSeeder.php';
$content = file_get_contents($seederPath);

// Fix the scholarship seeding part - add missing degree_id
$oldScholarshipCreate = "Scholarship::create([";
$newScholarshipCreate = "Scholarship::create([";

// Replace the scholarship creation method
$content = str_replace($oldScholarshipCreate, $newScholarshipCreate, $content);

// Add degree_id to scholarship creation
$oldScholarshipFields = "'title' => \$scholarship['title'],
                'description' => \$scholarship['description'],
                'funding_type' => \$scholarship['funding_type'],
                'country_id' => \$this->getCountryId(\$countries, \$scholarship['country_name']),
                'application_link' => \$scholarship['application_link'],
                'is_featured' => true,
                'slug' => \$this->generateSlug(\$scholarship['title']),";

$newScholarshipFields = "'title' => \$scholarship['title'],
                'description' => \$scholarship['description'],
                'funding_type' => \$scholarship['funding_type'],
                'country_id' => \$this->getCountryId(\$countries, \$scholarship['country_name']),
                'degree_id' => \$this->getDegreeId(\$degrees, \$scholarship['degree_names'][0] ?? 'Master'),
                'application_link' => \$scholarship['application_link'],
                'is_featured' => true,
                'slug' => \$this->generateSlug(\$scholarship['title']),";

$content = str_replace($oldScholarshipFields, $newScholarshipFields, $content);

// Add helper methods if they don't exist
if (!strpos($content, 'getDegreeId')) {
    $helperMethods = "
    
    private function getDegreeId(\$degrees, \$degreeName)
    {
        \$degreeName = strtolower(trim(\$degreeName));
        
        // Try to find exact match first
        foreach (\$degrees as \$degree) {
            if (strtolower(\$degree->name) === \$degreeName) {
                return \$degree->id;
            }
        }
        
        // Try partial match
        foreach (\$degrees as \$degree) {
            if (strpos(strtolower(\$degree->name), \$degreeName) !== false) {
                return \$degree->id;
            }
        }
        
        // Default to Master's degree if not found
        \$masterDegree = \$degrees->where('name', 'Master')->first();
        return \$masterDegree ? \$masterDegree->id : 1;
    }
    
    private function generateSlug(\$title)
    {
        return \\Illuminate\\Support\\Str::slug(\$title);
    }";
    
    // Add helper methods before the closing brace
    $content = str_replace("}\n", $helperMethods . "\n}\n", $content);
}

// Write the fixed file back
file_put_contents($seederPath, $content);

echo "✅ Fixed CompleteDatabaseSeeder.php" . PHP_EOL;
echo "Added degree_id field to scholarship creation" . PHP_EOL;
echo "Added helper methods for degree_id and slug generation" . PHP_EOL;

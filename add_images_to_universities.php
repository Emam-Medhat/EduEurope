<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ADDING IMAGES TO UNIVERSITIES ===\n\n";

// Image mapping for major universities
$universityImages = [
    'Harvard University' => 'https://images.unsplash.com/photo-1562774053-b1fca7e56d3c?auto=format&fit=crop&q=80&w=600',
    'Yale University' => 'https://images.unsplash.com/photo-1562774053-b1fca7e56d3c?auto=format&fit=crop&q=80&w=600',
    'Princeton University' => 'https://images.unsplash.com/photo-1562774053-b1fca7e56d3c?auto=format&fit=crop&q=80&w=600',
    'Columbia University' => 'https://images.unsplash.com/photo-1562774053-b1fca7e56d3c?auto=format&fit=crop&q=80&w=600',
    'Stanford University' => 'https://images.unsplash.com/photo-1562774053-b1fca7e56d3c?auto=format&fit=crop&q=80&w=600',
    'MIT' => 'https://images.unsplash.com/photo-1562774053-b1fca7e56d3c?auto=format&fit=crop&q=80&w=600',
    'University of Oxford' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'University of Cambridge' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'Imperial College London' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'Technical University of Munich' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'Ludwig Maximilian University of Munich' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&q=80&w=600',
    'Sorbonne University' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&q=80&w=600',
    'Delft University of Technology' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'University of Amsterdam' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'Karolinska Institute' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=600',
    'ETH Zurich' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Vienna' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Helsinki' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=600',
    'University of Copenhagen' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=600',
    'University of Oslo' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=600',
    'University of Barcelona' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&q=80&w=600',
    'University of Rome' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&q=80&w=600',
    'University of Warsaw' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'University of Prague' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Budapest' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Stockholm' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=600',
    'University of Brussels' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'University of Dublin' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'University of Athens' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&q=80&w=600',
    'University of Lisbon' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&q=80&w=600',
    'University of Zagreb' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Bucharest' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'University of Sofia' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Belgrade' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Warsaw' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'University of Tallinn' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=600',
    'University of Riga' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=600',
    'University of Vilnius' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Ljubljana' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'University of Bratislava' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
];

// Default images for different types of universities
$defaultImages = [
    'public' => 'https://images.unsplash.com/photo-1562774053-b1fca7e56d3c?auto=format&fit=crop&q=80&w=600',
    'private' => 'https://images.unsplash.com/photo-1519452575417-564c1401ecc4?auto=format&fit=crop&q=80&w=600',
    'technical' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=600',
    'research' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&q=80&w=600',
    'medical' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&q=80&w=600',
    'arts' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&q=80&w=600',
];

$universities = \App\Models\University::all();
$updatedCount = 0;

foreach ($universities as $university) {
    $imageUrl = null;
    
    // Check if we have a specific image for this university
    if (isset($universityImages[$university->name_en])) {
        $imageUrl = $universityImages[$university->name_en];
    } else {
        // Use default image based on university type
        $type = strtolower($university->type ?? 'public');
        if (isset($defaultImages[$type])) {
            $imageUrl = $defaultImages[$type];
        } else {
            // Fallback to public university image
            $imageUrl = $defaultImages['public'];
        }
    }
    
    // Update the university with the image
    $university->update([
        'cover_image' => $imageUrl,
        'logo_url' => 'https://images.unsplash.com/photo-1562774053-b1fca7e56d3c?auto=format&fit=crop&q=80&w=200'
    ]);
    
    $updatedCount++;
    echo "✅ Updated: {$university->name_en}\n";
}

echo "\n🎯 Updated {$updatedCount} universities with images!\n";
echo "🌐 All universities now have cover images and logos!\n";

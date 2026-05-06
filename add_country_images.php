<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ADDING COUNTRY FLAGS AND COVER IMAGES ===\n\n";

// Country flag and cover image URLs
$countryImages = [
    'United States' => [
        'flag' => 'https://flagcdn.com/w320/us.png',
        'cover' => 'https://images.unsplash.com/photo-1496442226666-8d4a0e62e6e9?w=800'
    ],
    'United Kingdom' => [
        'flag' => 'https://flagcdn.com/w320/gb.png',
        'cover' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800'
    ],
    'Germany' => [
        'flag' => 'https://flagcdn.com/w320/de.png',
        'cover' => 'https://images.unsplash.com/photo-1560969184-10fe8719e047?w=800'
    ],
    'France' => [
        'flag' => 'https://flagcdn.com/w320/fr.png',
        'cover' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800'
    ],
    'Netherlands' => [
        'flag' => 'https://flagcdn.com/w320/nl.png',
        'cover' => 'https://images.unsplash.com/photo-1534351590666-13e3e96b5017?w=800'
    ],
    'Sweden' => [
        'flag' => 'https://flagcdn.com/w320/se.png',
        'cover' => 'https://images.unsplash.com/photo-1509356843151-3e7d96241e11?w=800'
    ],
    'Switzerland' => [
        'flag' => 'https://flagcdn.com/w320/ch.png',
        'cover' => 'https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?w=800'
    ],
    'Russia' => [
        'flag' => 'https://flagcdn.com/w320/ru.png',
        'cover' => 'https://images.unsplash.com/photo-1513326738677-b964603b136d?w=800'
    ],
    'Hungary' => [
        'flag' => 'https://flagcdn.com/w320/hu.png',
        'cover' => 'https://images.unsplash.com/photo-1596484552834-6a58f850e0a1?w=800'
    ],
    'Turkey' => [
        'flag' => 'https://flagcdn.com/w320/tr.png',
        'cover' => 'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?w=800'
    ],
    'China' => [
        'flag' => 'https://flagcdn.com/w320/cn.png',
        'cover' => 'https://images.unsplash.com/photo-1508804185872-d7badad00f7d?w=800'
    ],
    'South Korea' => [
        'flag' => 'https://flagcdn.com/w320/kr.png',
        'cover' => 'https://images.unsplash.com/photo-1538485399081-719e74331372?w=800'
    ],
    'Japan' => [
        'flag' => 'https://flagcdn.com/w320/jp.png',
        'cover' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=800'
    ],
    'United Arab Emirates' => [
        'flag' => 'https://flagcdn.com/w320/ae.png',
        'cover' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800'
    ],
    'Kazakhstan' => [
        'flag' => 'https://flagcdn.com/w320/kz.png',
        'cover' => 'https://images.unsplash.com/photo-1504701954957-2010ec3bcec1?w=800'
    ],
    'Georgia' => [
        'flag' => 'https://flagcdn.com/w320/ge.png',
        'cover' => 'https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=800'
    ],
    'Denmark' => [
        'flag' => 'https://flagcdn.com/w320/dk.png',
        'cover' => 'https://images.unsplash.com/photo-1513622470522-26c3c8a854bc?w=800'
    ],
    'Finland' => [
        'flag' => 'https://flagcdn.com/w320/fi.png',
        'cover' => 'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?w=800'
    ],
    'Norway' => [
        'flag' => 'https://flagcdn.com/w320/no.png',
        'cover' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=800'
    ],
    'Belgium' => [
        'flag' => 'https://flagcdn.com/w320/be.png',
        'cover' => 'https://images.unsplash.com/photo-1555993539-1732b0258235?w=800'
    ],
    'Spain' => [
        'flag' => 'https://flagcdn.com/w320/es.png',
        'cover' => 'https://images.unsplash.com/photo-1583422409516-2895a77efded?w=800'
    ],
    'Italy' => [
        'flag' => 'https://flagcdn.com/w320/it.png',
        'cover' => 'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?w=800'
    ],
    'Portugal' => [
        'flag' => 'https://flagcdn.com/w320/pt.png',
        'cover' => 'https://images.unsplash.com/photo-1555881400-74d7acaacd8b?w=800'
    ],
    'Czech Republic' => [
        'flag' => 'https://flagcdn.com/w320/cz.png',
        'cover' => 'https://images.unsplash.com/photo-1541849546-216549ae216d?w=800'
    ],
];

$countries = \App\Models\Country::all();
$updatedCount = 0;

foreach ($countries as $country) {
    $countryName = $country->name_en;
    
    if (isset($countryImages[$countryName])) {
        $country->flag_url = $countryImages[$countryName]['flag'];
        $country->cover_image = $countryImages[$countryName]['cover'];
        $country->save();
        
        $updatedCount++;
        echo "✅ Updated: {$countryName} with flag and cover image\n";
    } else {
        echo "⚠️  No images found for: {$countryName}\n";
    }
}

echo "\n📊 Summary:\n";
echo "Total countries: {$countries->count()}\n";
echo "Countries updated with images: {$updatedCount}\n";

echo "\n=== COUNTRY IMAGES ADDED SUCCESSFULLY ===\n";

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Country extends Model
{
    use HasFactory, HasSlug, SoftDeletes;

    protected $fillable = [
        'name_en',
        'name_ar',
        'slug',
        'code',
        'region',
        'tuition_currency',
        'flag_url',
        'cover_image',
        'description',
        'description_ar',
        'is_active',
        'is_featured',
        'universities_count',
        'scholarships_count',
        'avg_tuition_fee',
        'living_cost_estimate',
        'study_opportunities_summary',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'universities_count' => 'integer',
        'scholarships_count' => 'integer',
        'avg_tuition_fee' => 'decimal:2',
        'living_cost_estimate' => 'array',
    ];

    protected $dates = [
        'deleted_at',
    ];

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name_en')
            ->saveSlugsTo('slug');
    }

    /**
     * Relationships
     */
    public function universities()
    {
        return $this->hasMany(University::class);
    }

    public function scholarships()
    {
        return $this->hasMany(Scholarship::class);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByRegion($query, $region)
    {
        return $query->where('region', $region);
    }

    /**
     * Accessors
     */
    public function getFlagUrlAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        $iso2 = [
            'DEU'=>'de','FRA'=>'fr','GBR'=>'gb','NLD'=>'nl','SWE'=>'se','NOR'=>'no',
            'DNK'=>'dk','CHE'=>'ch','AUT'=>'at','ITA'=>'it','ESP'=>'es','PRT'=>'pt',
            'POL'=>'pl','HUN'=>'hu','CZE'=>'cz','BEL'=>'be','FIN'=>'fi','IRL'=>'ie',
            'USA'=>'us','CAN'=>'ca','JPN'=>'jp','CHN'=>'cn','KOR'=>'kr','TUR'=>'tr','SAU'=>'sa',
        ];
        
        $code = $iso2[$this->code] ?? strtolower(substr($this->code, 0, 2));
        return "https://flagcdn.com/w80/{$code}.png";
    }

    /**
     * Get dynamic counts (if column is 0 or needed for refresh)
     */
    public function refreshCounts()
    {
        $this->update([
            'universities_count' => $this->universities()->published()->count(),
            'scholarships_count' => $this->scholarships()->published()->count(),
        ]);
    }
}

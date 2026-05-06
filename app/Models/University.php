<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'name_en',
        'name_ar',
        'slug',
        'city',
        'type',
        'qs_ranking',
        'the_ranking',
        'founded_year',
        'student_count',
        'acceptance_rate',
        'tuition_range',
        'tuition_min',
        'tuition_max',
        'website_url',
        'email',
        'logo_url',
        'cover_image',
        'cover_image_id',
        'logo_image_id',
        'description',
        'description_ar',
        'is_active',
        'is_verified',
        'is_featured',
        'status',
        'views_count',
        'saves_count',
        'source_url',
        'last_verified_at',
        'admission_requirements',
    ];

    protected $casts = [
        'qs_ranking' => 'integer',
        'the_ranking' => 'integer',
        'founded_year' => 'integer',
        'student_count' => 'integer',
        'acceptance_rate' => 'decimal:2',
        'tuition_min' => 'integer',
        'tuition_max' => 'integer',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
        'saves_count' => 'integer',
        'last_verified_at' => 'datetime',
        'admission_requirements' => 'array',
    ];

    protected $dates = [
        'deleted_at',
    ];

    /**
     * Accessors
     */
    public function getTuitionRangeFormattedAttribute()
    {
        if ($this->tuition_min == 0 && $this->tuition_max == 0) {
            return 'مجانية / رمزية';
        }

        $currency = $this->country->tuition_currency ?? '$';
        
        if ($this->tuition_min == $this->tuition_max) {
            return number_format($this->tuition_min) . ' ' . $currency;
        }

        return number_format($this->tuition_min) . ' - ' . number_format($this->tuition_max) . ' ' . $currency;
    }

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
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function scholarships()
    {
        return $this->hasMany(Scholarship::class);
    }

    public function programs()
    {
        return $this->hasMany(Program::class);
    }

    public function rankings()
    {
        return $this->hasMany(Ranking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Scopes
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->published();
    }

    public function scopeByCountry($query, $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    public function scopeTopRanked($query)
    {
        return $query->whereHas('rankings', fn($q) => $q->where('source', 'QS'))
            ->with('rankings');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Accessors
     */
    public function getTuitionRangeAttribute($value)
    {
        if ($value) {
            return $value;
        }

        if ($this->tuition_min && $this->tuition_max) {
            return "$" . number_format($this->tuition_min) . " - $" . number_format($this->tuition_max) . "/year";
        } elseif ($this->tuition_min) {
            return "From $" . number_format($this->tuition_min) . "/year";
        } elseif ($this->tuition_max) {
            return "Up to $" . number_format($this->tuition_max) . "/year";
        }
        
        return "Tuition not specified";
    }

    public function getStudentCountFormattedAttribute()
    {
        if (!$this->student_count) return 'N/A';
        if ($this->student_count >= 1000) {
            return number_format($this->student_count / 1000, 1) . 'K';
        }
        return number_format($this->student_count);
    }

    public function getAcceptanceRateFormattedAttribute()
    {
        if (!$this->acceptance_rate) return 'N/A';
        return $this->acceptance_rate . '%';
    }

    public function getFoundedYearFormattedAttribute()
    {
        return $this->founded_year;
    }

    public function getTypeFormattedAttribute()
    {
        $types = [
            'public' => 'Public University',
            'private' => 'Private University',
            'technical' => 'Technical University',
            'research' => 'Research University',
        ];

        return $types[$this->type] ?? ucfirst($this->type);
    }

    public function getTypeFormattedArAttribute()
    {
        $types = [
            'public' => 'جامعة حكومية',
            'private' => 'جامعة خاصة',
            'technical' => 'جامعة تقنية',
            'research' => 'جامعة بحثية',
        ];

        return $types[$this->type] ?? ucfirst($this->type);
    }

    public function getLocationAttribute()
    {
        return $this->city . ", " . ($this->country->name_en ?? '');
    }

    public function getLocationArAttribute()
    {
        return $this->city . "، " . ($this->country->name_ar ?? $this->country->name_en);
    }

    /**
     * Count relationships
     */
    public function getScholarshipsCountAttribute()
    {
        return $this->scholarships()->published()->count();
    }

    /**
     * Methods
     */
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function incrementSaves()
    {
        $this->increment('saves_count');
    }

    public function decrementSaves()
    {
        $this->decrement('saves_count');
    }

    /**
     * Check if university has specific features
     */
    public function hasScholarships()
    {
        return $this->scholarships()->published()->exists();
    }

    public function isVerified()
    {
        return $this->is_verified;
    }

    public function coverImage()
    {
        return $this->belongsTo(UniversityImage::class, 'cover_image_id');
    }

    public function logoImage()
    {
        return $this->belongsTo(UniversityImage::class, 'logo_image_id');
    }
}

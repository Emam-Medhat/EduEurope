<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Carbon\Carbon;

class Scholarship extends Model
{
    use HasFactory, HasSlug, SoftDeletes;

    protected $fillable = [
        'country_id',
        'university_id',
        'degree_id',
        'program_id',
        'title',
        'title_ar',
        'slug',
        'provider_name',
        'image_url',
        'provider_type',
        'funding_type',
        'covers_tuition',
        'covers_living',
        'covers_airfare',
        'covers_health_insurance',
        'covers_books',
        'monthly_stipend',
        'total_value',
        'eligible_nationalities',
        'gender_requirement',
        'age_min',
        'age_max',
        'gpa_minimum',
        'gpa_scale',
        'english_required',
        'ielts_minimum',
        'toefl_minimum',
        'duolingo_minimum',
        'language_waiver_conditions',
        'description',
        'description_ar',
        'requirements_text',
        'documents_required',
        'application_open_date',
        'application_deadline',
        'is_rolling_deadline',
        'duration_months',
        'renewable',
        'renewal_conditions',
        'interview_required',
        'reference_letters_count',
        'application_link',
        'status',
        'is_verified',
        'is_featured',
        'difficulty_level',
        'source_url',
        'views_count',
        'saves_count',
        'last_verified_at',
    ];

    protected $casts = [
        'covers_tuition' => 'boolean',
        'covers_living' => 'boolean',
        'covers_airfare' => 'boolean',
        'covers_health_insurance' => 'boolean',
        'covers_books' => 'boolean',
        'monthly_stipend' => 'integer',
        'total_value' => 'integer',
        'eligible_nationalities' => 'array',
        'gender_requirement' => 'string',
        'age_min' => 'integer',
        'age_max' => 'integer',
        'gpa_minimum' => 'decimal:2',
        'gpa_scale' => 'string',
        'english_required' => 'boolean',
        'ielts_minimum' => 'decimal:1',
        'toefl_minimum' => 'integer',
        'duolingo_minimum' => 'integer',
        'documents_required' => 'array',
        'application_open_date' => 'date',
        'application_deadline' => 'date',
        'is_rolling_deadline' => 'boolean',
        'duration_months' => 'integer',
        'renewable' => 'boolean',
        'interview_required' => 'boolean',
        'reference_letters_count' => 'integer',
        'status' => 'string',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'difficulty_level' => 'integer',
        'views_count' => 'integer',
        'saves_count' => 'integer',
        'last_verified_at' => 'datetime',
    ];

    protected $dates = [
        'application_open_date',
        'application_deadline',
        'last_verified_at',
        'deleted_at',
    ];

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    /**
     * Relationships
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function savedByUsers()
    {
        return $this->belongsToMany(User::class, 'saved_scholarships')
            ->withPivot('notes')
            ->withTimestamps();
    }

    /**
     * Scopes
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeFull($query)
    {
        return $query->where('funding_type', 'full');
    }

    public function scopeClosingSoon($query)
    {
        return $query->where('application_deadline', '>=', now())
            ->where('application_deadline', '<=', now()->addDays(30))
            ->where('is_rolling_deadline', false);
    }

    public function scopeFilter($query, array $filters)
    {
        // Keyword search
        if (!empty($filters['q'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'LIKE', "%{$filters['q']}%")
                  ->orWhere('description', 'LIKE', "%{$filters['q']}%")
                  ->orWhere('provider_name', 'LIKE', "%{$filters['q']}%");
            });
        }

        // Country filter
        if (!empty($filters['country_id'])) {
            if (is_array($filters['country_id'])) {
                $query->whereIn('country_id', $filters['country_id']);
            } else {
                $query->where('country_id', $filters['country_id']);
            }
        }

        // Degree filter
        if (!empty($filters['degree_id'])) {
            if (is_array($filters['degree_id'])) {
                $query->whereIn('degree_id', $filters['degree_id']);
            } else {
                $query->where('degree_id', $filters['degree_id']);
            }
        }

        // Program filter
        if (!empty($filters['program_id'])) {
            if (is_array($filters['program_id'])) {
                $query->whereIn('program_id', $filters['program_id']);
            } else {
                $query->where('program_id', $filters['program_id']);
            }
        }

        // Funding type filter
        if (!empty($filters['funding_type'])) {
            $query->where('funding_type', $filters['funding_type']);
        }

        // Coverage filters
        if (!empty($filters['covers_tuition'])) {
            $query->where('covers_tuition', true);
        }
        if (!empty($filters['covers_living'])) {
            $query->where('covers_living', true);
        }
        if (!empty($filters['covers_airfare'])) {
            $query->where('covers_airfare', true);
        }

        // Deadline filter
        if (!empty($filters['deadline_months'])) {
            $query->where('application_deadline', '>=', now())
                ->where('application_deadline', '<=', now()->addMonths($filters['deadline_months']))
                ->where('is_rolling_deadline', false);
        }

        // GPA filter
        if (!empty($filters['gpa_max'])) {
            $query->where(function ($q) use ($filters) {
                $q->whereNull('gpa_minimum')
                  ->orWhere('gpa_minimum', '<=', $filters['gpa_max']);
            });
        }

        // English requirement filter
        if (isset($filters['english_required'])) {
            $query->where('english_required', $filters['english_required']);
        }

        // Sort
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'deadline_asc':
                    $query->orderBy('application_deadline', 'asc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'most_popular':
                    $query->orderBy('views_count', 'desc')->orderBy('saves_count', 'desc');
                    break;
                default:
                    $query->orderBy('application_deadline', 'asc');
            }
        } else {
            $query->orderBy('application_deadline', 'asc');
        }

        return $query;
    }

    /**
     * Accessors
     */
    public function getIsExpiredAttribute()
    {
        if ($this->is_rolling_deadline) {
            return false;
        }
        
        return $this->application_deadline && $this->application_deadline->isPast();
    }

    public function getDaysUntilDeadlineAttribute()
    {
        if ($this->is_rolling_deadline || !$this->application_deadline) {
            return null;
        }
        
        return now()->diffInDays($this->application_deadline, false);
    }

    public function getDeadlineStatusAttribute()
    {
        $days = $this->days_until_deadline;
        
        if ($this->is_rolling_deadline) {
            return 'rolling';
        }
        
        if ($days === null) {
            return 'not_specified';
        }
        
        if ($days < 0) {
            return 'expired';
        } elseif ($days <= 30) {
            return 'urgent';
        } elseif ($days <= 90) {
            return 'soon';
        } else {
            return 'plenty';
        }
    }

    public function getDeadlineFormattedAttribute()
    {
        if ($this->is_rolling_deadline) {
            return 'Rolling deadline';
        }
        
        return $this->application_deadline ? $this->application_deadline->format('M d, Y') : 'Not specified';
    }

    public function getFundingTypeFormattedAttribute()
    {
        return strtoupper($this->funding_type);
    }

    public function getTotalValueFormattedAttribute()
    {
        return $this->total_value ? '$' . number_format($this->total_value) : 'Not specified';
    }

    public function getMonthlyStipendFormattedAttribute()
    {
        return $this->monthly_stipend ? '$' . number_format($this->monthly_stipend) . '/month' : null;
    }

    public function getEligibleNationalitiesFormattedAttribute()
    {
        if (is_null($this->eligible_nationalities)) {
            return 'All nationalities';
        }
        
        return implode(', ', $this->eligible_nationalities);
    }

    public function getGpaRequirementFormattedAttribute()
    {
        if (!$this->gpa_minimum) {
            return 'Not specified';
        }
        
        return $this->gpa_minimum . ' on ' . $this->gpa_scale . ' scale';
    }

    public function getEnglishRequirementFormattedAttribute()
    {
        if (!$this->english_required) {
            return 'Not required';
        }
        
        $requirements = [];
        
        if ($this->ielts_minimum) {
            $requirements[] = 'IELTS: ' . $this->ielts_minimum;
        }
        
        if ($this->toefl_minimum) {
            $requirements[] = 'TOEFL: ' . $this->toefl_minimum;
        }
        
        if ($this->duolingo_minimum) {
            $requirements[] = 'Duolingo: ' . $this->duolingo_minimum;
        }
        
        return $requirements ? implode(' | ', $requirements) : 'Required (details not specified)';
    }

    public function getCoverageBadgesAttribute()
    {
        $badges = [];
        
        if ($this->covers_tuition) $badges[] = 'Tuition';
        if ($this->covers_living) $badges[] = 'Living';
        if ($this->covers_airfare) $badges[] = 'Airfare';
        if ($this->covers_health_insurance) $badges[] = 'Health';
        if ($this->covers_books) $badges[] = 'Books';
        
        return $badges;
    }

    public function getDurationFormattedAttribute()
    {
        if ($this->duration_months) {
            $years = floor($this->duration_months / 12);
            $months = $this->duration_months % 12;
            
            if ($years > 0 && $months > 0) {
                return $years . ' year' . ($years > 1 ? 's' : '') . ' ' . $months . ' month' . ($months > 1 ? 's' : '');
            } elseif ($years > 0) {
                return $years . ' year' . ($years > 1 ? 's' : '');
            } else {
                return $months . ' month' . ($months > 1 ? 's' : '');
            }
        }
        
        return 'Not specified';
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

    public function isEligibleForNationality($nationality)
    {
        if (is_null($this->eligible_nationalities)) {
            return true;
        }
        
        return in_array($nationality, $this->eligible_nationalities);
    }

    public function isEligibleForAge($age)
    {
        if ($this->age_min && $age < $this->age_min) {
            return false;
        }
        
        if ($this->age_max && $age > $this->age_max) {
            return false;
        }
        
        return true;
    }

    public function isEligibleForGpa($gpa, $scale = '4.0')
    {
        if (!$this->gpa_minimum) {
            return true;
        }
        
        // Convert GPA to the scholarship's scale if needed
        if ($scale !== $this->gpa_scale) {
            // Simple conversion logic - you might want to make this more sophisticated
            if ($scale === '4.0' && $this->gpa_scale === '5.0') {
                $gpa = ($gpa / 4.0) * 5.0;
            } elseif ($scale === '5.0' && $this->gpa_scale === '4.0') {
                $gpa = ($gpa / 5.0) * 4.0;
            }
        }
        
        return $gpa >= $this->gpa_minimum;
    }

    public function isFullyFunded()
    {
        return $this->funding_type === 'full';
    }

    public function isPartiallyFunded()
    {
        return $this->funding_type === 'partial';
    }

    public function isVerified()
    {
        return $this->is_verified;
    }

    public function isFeatured()
    {
        return $this->is_featured;
    }

    public function isClosingSoon()
    {
        return $this->deadline_status === 'urgent';
    }

    public function isExpired()
    {
        return $this->deadline_status === 'expired';
    }
}

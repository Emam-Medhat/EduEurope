<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Degree extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'name',
        'name_ar',
        'slug',
        'level',
    ];

    protected $casts = [
        'level' => 'integer',
    ];

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    /**
     * Relationships
     */
    public function scholarships()
    {
        return $this->hasMany(Scholarship::class);
    }

    /**
     * Scopes
     */
    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    /**
     * Accessors
     */
    public function getLevelFormattedAttribute()
    {
        return match($this->level) {
            1 => 'Bachelor\'s',
            2 => 'Master\'s',
            3 => 'PhD',
            4 => 'Postdoc',
            default => 'Unknown',
        };
    }

    public function getLevelFormattedArAttribute()
    {
        return match($this->level) {
            1 => 'بكالوريوس',
            2 => 'ماجستير',
            3 => 'دكتوراه',
            4 => 'ما بعد الدكتوراه',
            default => 'غير معروف',
        };
    }

    public function getLevelShortAttribute()
    {
        return match($this->level) {
            1 => 'Bachelor',
            2 => 'Master',
            3 => 'PhD',
            4 => 'Postdoc',
            default => 'Unknown',
        };
    }

    /**
     * Methods
     */
    public function getScholarshipsCount()
    {
        return $this->scholarships()->published()->count();
    }

    public function isUndergraduate()
    {
        return $this->level === 1;
    }

    public function isGraduate()
    {
        return in_array($this->level, [2, 3]);
    }

    public function isPostgraduate()
    {
        return $this->level === 4;
    }
}

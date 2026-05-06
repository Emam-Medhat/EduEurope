<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class ProgramCategory extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'name_en',
        'name_ar',
        'slug',
        'icon',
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
    public function programs()
    {
        return $this->hasMany(Program::class, 'category_id');
    }
}

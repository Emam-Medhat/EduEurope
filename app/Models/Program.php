<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'university_id',
        'category_id',
        'name_en',
        'name_ar',
        'level',
        'language',
        'duration',
        'tuition',
        'faculty_en',
        'faculty_ar',
        'application_url',
    ];

    protected $casts = [
        'tuition' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function category()
    {
        return $this->belongsTo(ProgramCategory::class, 'category_id');
    }
}

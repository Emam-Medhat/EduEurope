<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'phone', 'date_of_birth', 'gender', 'nationality',
        'country_of_residence', 'city', 'education_level', 'current_university',
        'field_of_study', 'gpa', 'gpa_scale', 'graduation_year',
        'languages', 'test_scores', 'statement_of_purpose',
        'linkedin_url', 'portfolio_url', 'preferred_countries',
        'preferred_fields', 'profile_completion',
    ];

    protected $casts = [
        'date_of_birth'      => 'date',
        'languages'          => 'array',
        'test_scores'        => 'array',
        'preferred_countries'=> 'array',
        'preferred_fields'   => 'array',
        'gpa'                => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Calculate and update profile completion percentage
     */
    public function calculateCompletion(): int
    {
        $fields = [
            'phone', 'date_of_birth', 'gender', 'nationality',
            'country_of_residence', 'education_level', 'current_university',
            'field_of_study', 'gpa', 'graduation_year', 'languages',
            'test_scores', 'statement_of_purpose',
        ];

        $filled = 0;
        foreach ($fields as $field) {
            $value = $this->$field;
            if (!empty($value)) $filled++;
        }

        return (int) round(($filled / count($fields)) * 100);
    }

    public function getIeltsScore(): ?float
    {
        $scores = $this->test_scores ?? [];
        return collect($scores)->firstWhere('test', 'IELTS')['score'] ?? null;
    }

    public function getToeflScore(): ?int
    {
        $scores = $this->test_scores ?? [];
        return collect($scores)->firstWhere('test', 'TOEFL')['score'] ?? null;
    }
}

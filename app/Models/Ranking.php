<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ranking extends Model
{
    use HasFactory;

    protected $fillable = [
        'university_id',
        'source',
        'rank',
        'year',
        'subject',
    ];

    /**
     * Relationships
     */
    public function university()
    {
        return $this->belongsTo(University::class);
    }
}

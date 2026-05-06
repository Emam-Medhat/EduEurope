<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UniversityImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'path',
        'mime_type',
        'size',
    ];

    public function universities()
    {
        return $this->hasMany(University::class);
    }

    public function getUrlAttribute()
    {
        return asset('storage/' . $this->path);
    }
}

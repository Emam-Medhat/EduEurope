<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'key', 'secret', 'plan',
        'requests_per_day', 'requests_today', 'requests_reset_date',
        'last_used_at', 'expires_at', 'is_active', 'allowed_ips', 'scopes',
    ];

    protected $casts = [
        'last_used_at'        => 'datetime',
        'expires_at'          => 'datetime',
        'requests_reset_date' => 'date',
        'is_active'           => 'boolean',
        'allowed_ips'         => 'array',
        'scopes'              => 'array',
    ];

    protected $hidden = ['secret'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generate(): array
    {
        return [
            'key'    => 'edu_' . bin2hex(random_bytes(16)),
            'secret' => hash('sha256', bin2hex(random_bytes(32))),
        ];
    }

    public function isValid(): bool
    {
        return $this->is_active
            && ($this->expires_at === null || $this->expires_at->isFuture())
            && $this->requests_today < $this->requests_per_day;
    }

    public function incrementUsage(): void
    {
        // Reset daily counter if new day
        if ($this->requests_reset_date?->isToday() === false) {
            $this->update([
                'requests_today'      => 1,
                'requests_reset_date' => now()->toDateString(),
                'last_used_at'        => now(),
            ]);
        } else {
            $this->increment('requests_today');
            $this->update(['last_used_at' => now()]);
        }
    }

    public function remainingRequests(): int
    {
        return max(0, $this->requests_per_day - $this->requests_today);
    }
}

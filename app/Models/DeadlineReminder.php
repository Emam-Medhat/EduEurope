<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeadlineReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'trackable_type', 'trackable_id', 'title',
        'deadline_date', 'type', 'is_completed',
        'notify_1_week', 'notify_3_days', 'notify_1_day', 'notes',
    ];

    protected $casts = [
        'deadline_date'  => 'date',
        'is_completed'   => 'boolean',
        'notify_1_week'  => 'boolean',
        'notify_3_days'  => 'boolean',
        'notify_1_day'   => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trackable()
    {
        return $this->morphTo();
    }

    public function getDaysUntilDeadlineAttribute(): int
    {
        return max(0, now()->diffInDays($this->deadline_date, false));
    }

    public function isUrgent(): bool
    {
        return $this->days_until_deadline <= 3 && !$this->is_completed;
    }
}

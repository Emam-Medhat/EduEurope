<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'plan_id', 'status', 'billing_cycle',
        'stripe_subscription_id', 'stripe_customer_id', 'payment_method',
        'trial_ends_at', 'current_period_start', 'current_period_end',
        'cancelled_at', 'ends_at', 'metadata',
    ];

    protected $casts = [
        'trial_ends_at'          => 'datetime',
        'current_period_start'   => 'datetime',
        'current_period_end'     => 'datetime',
        'cancelled_at'           => 'datetime',
        'ends_at'                => 'datetime',
        'metadata'               => 'array',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function invoices()
    {
        return $this->hasMany(SubscriptionInvoice::class);
    }

    // ─── Status Helpers ───────────────────────────────────────────────────────

    public function isActive(): bool
    {
        return in_array($this->status, ['active', 'trialing']);
    }

    public function isCancelled(): bool
    {
        return !is_null($this->cancelled_at);
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired'
            || ($this->ends_at && $this->ends_at->isPast());
    }

    public function isOnTrial(): bool
    {
        return $this->status === 'trialing'
            && $this->trial_ends_at
            && $this->trial_ends_at->isFuture();
    }

    public function daysUntilRenewal(): int
    {
        if (!$this->current_period_end) return 0;
        return max(0, now()->diffInDays($this->current_period_end, false));
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'active'     => ['label' => 'Active',      'class' => 'badge-success'],
            'trialing'   => ['label' => 'Trial',       'class' => 'badge-info'],
            'cancelled'  => ['label' => 'Cancelled',   'class' => 'badge-warning'],
            'expired'    => ['label' => 'Expired',     'class' => 'badge-danger'],
            'past_due'   => ['label' => 'Past Due',    'class' => 'badge-danger'],
            default      => ['label' => 'Unknown',     'class' => 'badge-secondary'],
        };
    }
}

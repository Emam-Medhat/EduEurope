<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price_monthly', 'price_yearly',
        'currency', 'stripe_monthly_price_id', 'stripe_yearly_price_id',
        'max_saved_scholarships', 'max_applications', 'max_comparisons',
        'has_ai_matcher', 'has_essay_review', 'has_deadline_alerts',
        'has_api_access', 'has_priority_support', 'api_requests_per_day',
        'features', 'badge_color', 'icon', 'is_popular', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'features'             => 'array',
        'has_ai_matcher'       => 'boolean',
        'has_essay_review'     => 'boolean',
        'has_deadline_alerts'  => 'boolean',
        'has_api_access'       => 'boolean',
        'has_priority_support' => 'boolean',
        'is_popular'           => 'boolean',
        'is_active'            => 'boolean',
        'price_monthly'        => 'decimal:2',
        'price_yearly'         => 'decimal:2',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function isFree(): bool
    {
        return $this->price_monthly == 0;
    }

    public function getYearlySavings(): float
    {
        $monthlyTotal = $this->price_monthly * 12;
        return max(0, $monthlyTotal - $this->price_yearly);
    }

    public function getYearlySavingsPercentage(): int
    {
        if ($this->price_monthly == 0) return 0;
        $savings = $this->getYearlySavings();
        return (int) round(($savings / ($this->price_monthly * 12)) * 100);
    }

    // Formatted price helpers for Blade
    public function formattedMonthly(): string
    {
        return $this->price_monthly == 0 ? 'Free' : '$' . number_format($this->price_monthly, 0);
    }

    public function formattedYearly(): string
    {
        return $this->price_yearly == 0 ? 'Free' : '$' . number_format($this->price_yearly, 0);
    }
}

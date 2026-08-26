<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'avatar', 'nationality', 'bio', 'preferred_country'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function savedScholarships()
    {
        return $this->belongsToMany(Scholarship::class, 'saved_scholarships')
            ->withPivot('notes')
            ->withTimestamps();
    }

    public function savedUniversities()
    {
        return $this->belongsToMany(University::class, 'saved_universities')
            ->withPivot('notes')
            ->withTimestamps();
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class)->latest();
    }

    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function applications()
    {
        return $this->hasMany(UserApplication::class);
    }

    public function apiKeys()
    {
        return $this->hasMany(ApiKey::class);
    }

    public function notifications()
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    public function deadlineReminders()
    {
        return $this->hasMany(DeadlineReminder::class)->orderBy('deadline_date');
    }

    public function invoices()
    {
        return $this->hasMany(SubscriptionInvoice::class)->latest();
    }

    // ─── Subscription Helpers ─────────────────────────────────────────────────

    /**
     * Get the user's currently active subscription (with plan eager-loaded).
     */
    public function activeSubscription(): ?Subscription
    {
        return $this->subscriptions()
            ->with('plan')
            ->where('status', 'active')
            ->orWhere('status', 'trialing')
            ->first();
    }

    /**
     * Get the user's current plan (defaults to Free plan).
     */
    public function currentPlan(): Plan
    {
        $sub = $this->activeSubscription();
        if ($sub) return $sub->plan;

        return Plan::where('slug', 'free')->first()
            ?? new Plan(['name' => 'Free', 'slug' => 'free', 'price_monthly' => 0]);
    }

    /**
     * Check if user is subscribed to a specific plan or higher.
     * Hierarchy: elite > pro > free
     */
    public function hasPlan(string $planSlug): bool
    {
        $hierarchy = ['free' => 0, 'pro' => 1, 'elite' => 2];
        $userPlanSlug = $this->currentPlan()->slug;

        $userLevel = $hierarchy[$userPlanSlug] ?? 0;
        $requiredLevel = $hierarchy[$planSlug] ?? 0;

        return $userLevel >= $requiredLevel;
    }

    /**
     * Check if user can use a specific feature based on their plan.
     * Usage: $user->can_feature('has_ai_matcher')
     */
    public function canFeature(string $feature): bool
    {
        if ($this->isAdmin()) return true;
        $plan = $this->currentPlan();
        return (bool) ($plan->$feature ?? false);
    }

    /**
     * Check numeric limit (e.g. max_saved_scholarships).
     * -1 means unlimited.
     */
    public function withinLimit(string $limitField, int $currentCount): bool
    {
        if ($this->isAdmin()) return true;
        $plan = $this->currentPlan();
        $limit = $plan->$limitField ?? 0;
        return $limit === -1 || $currentCount < $limit;
    }

    // ─── General Helpers ──────────────────────────────────────────────────────

    public function isAdmin()
    {
        return $this->hasRole('admin') || $this->isSuperAdmin();
    }

    public function isSuperAdmin()
    {
        return $this->hasRole('super_admin');
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }

    public function getSavedScholarshipsCount()
    {
        return $this->savedScholarships()->count();
    }

    public function hasSavedScholarship($scholarshipId)
    {
        return $this->savedScholarships()->where('scholarship_id', $scholarshipId)->exists();
    }

    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->whereNull('read_at')->count();
    }
}

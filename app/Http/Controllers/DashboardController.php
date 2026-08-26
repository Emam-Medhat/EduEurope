<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\UserApplication;
use App\Models\DeadlineReminder;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Main dashboard overview.
     */
    public function index()
    {
        $user    = Auth::user();
        $plan    = $user->currentPlan();
        $sub     = $user->activeSubscription();
        $profile = $user->studentProfile;

        // Stats
        $stats = [
            'saved_scholarships'  => $user->savedScholarships()->count(),
            'saved_universities'  => $user->savedUniversities()->count(),
            'applications'        => $user->applications()->count(),
            'pending_deadlines'   => $user->deadlineReminders()
                ->where('is_completed', false)
                ->where('deadline_date', '>=', now()->toDateString())
                ->count(),
        ];

        // Recent applications
        $recentApplications = $user->applications()
            ->with(['university', 'program'])
            ->latest()
            ->take(5)
            ->get();

        // Upcoming deadlines (next 30 days)
        $upcomingDeadlines = $user->deadlineReminders()
            ->where('is_completed', false)
            ->whereBetween('deadline_date', [now(), now()->addDays(30)])
            ->orderBy('deadline_date')
            ->take(5)
            ->get();

        // Saved scholarships preview
        $savedScholarships = $user->savedScholarships()
            ->latest('saved_scholarships.created_at')
            ->take(6)
            ->get();

        // Unread notifications
        $notifications = $user->notifications()
            ->whereNull('read_at')
            ->take(5)
            ->get();

        // Profile completion
        $profileCompletion = $profile ? $profile->calculateCompletion() : 0;

        return view('dashboard.index', compact(
            'user', 'plan', 'sub', 'profile', 'stats',
            'recentApplications', 'upcomingDeadlines',
            'savedScholarships', 'notifications', 'profileCompletion'
        ));
    }

    /**
     * Application tracker page.
     */
    public function applications()
    {
        $user = Auth::user();
        $applications = $user->applications()
            ->with(['university', 'program'])
            ->orderBy('deadline', 'asc')
            ->paginate(10);

        return view('dashboard.applications', compact('applications'));
    }

    /**
     * Create a new application tracker entry.
     */
    public function storeApplication(Request $request)
    {
        $user = Auth::user();

        // Plan limit check
        $count = $user->applications()->count();
        if (!$user->withinLimit('max_applications', $count)) {
            return back()->with('error', 'You have reached your plan\'s application limit. Upgrade to track more.');
        }

        $request->validate([
            'university_id' => 'required|exists:universities,id',
            'program_id'    => 'nullable|exists:programs,id',
            'deadline'      => 'nullable|date',
            'notes'         => 'nullable|string|max:1000',
        ]);

        UserApplication::create([
            'user_id'       => $user->id,
            'university_id' => $request->university_id,
            'program_id'    => $request->program_id,
            'status'        => 'planning',
            'deadline'      => $request->deadline,
            'notes'         => $request->notes,
        ]);

        return back()->with('success', 'Application added to tracker!');
    }

    /**
     * Update application status.
     */
    public function updateApplication(Request $request, UserApplication $application)
    {
        // Ensure owns this application
        abort_if($application->user_id !== Auth::id(), 403);

        $request->validate([
            'status' => 'required|in:planning,applied,under_review,accepted,rejected,waitlisted',
            'notes'  => 'nullable|string|max:1000',
        ]);

        $application->update([
            'status' => $request->status,
            'notes'  => $request->notes,
        ]);

        return back()->with('success', 'Application status updated!');
    }

    /**
     * Saved scholarships page.
     */
    public function saved()
    {
        $user = Auth::user();
        $savedScholarships = $user->savedScholarships()->paginate(12);
        $savedUniversities = $user->savedUniversities()->paginate(6);

        return view('dashboard.saved', compact('savedScholarships', 'savedUniversities'));
    }

    /**
     * Toggle save/unsave a scholarship.
     */
    public function toggleSaveScholarship(Request $request, $scholarshipId)
    {
        $user = Auth::user();

        if ($user->hasSavedScholarship($scholarshipId)) {
            $user->savedScholarships()->detach($scholarshipId);
            $saved = false;
        } else {
            // Plan limit check
            $count = $user->savedScholarships()->count();
            if (!$user->withinLimit('max_saved_scholarships', $count)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'error'   => 'limit_reached',
                        'message' => 'Upgrade your plan to save more scholarships.',
                        'upgrade' => route('pricing'),
                    ], 403);
                }
                return back()->with('error', 'Upgrade your plan to save more scholarships.');
            }
            $user->savedScholarships()->attach($scholarshipId, ['notes' => $request->notes]);
            $saved = true;
        }

        if ($request->expectsJson()) {
            return response()->json(['saved' => $saved]);
        }

        return back()->with('success', $saved ? 'Scholarship saved!' : 'Scholarship removed from saved.');
    }

    /**
     * Student profile page.
     */
    public function profile()
    {
        $user    = Auth::user();
        $profile = $user->studentProfile ?? new StudentProfile();

        return view('dashboard.profile', compact('user', 'profile'));
    }

    /**
     * Update student profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'phone'               => 'nullable|string|max:20',
            'date_of_birth'       => 'nullable|date',
            'gender'              => 'nullable|string',
            'nationality'         => 'nullable|string|max:100',
            'country_of_residence'=> 'nullable|string|max:100',
            'city'                => 'nullable|string|max:100',
            'education_level'     => 'nullable|string',
            'current_university'  => 'nullable|string|max:200',
            'field_of_study'      => 'nullable|string|max:200',
            'gpa'                 => 'nullable|numeric|min:0|max:5',
            'gpa_scale'           => 'nullable|string',
            'graduation_year'     => 'nullable|integer|min:1990|max:2035',
            'linkedin_url'        => 'nullable|url',
            'portfolio_url'       => 'nullable|url',
            'statement_of_purpose'=> 'nullable|string|max:5000',
        ]);

        $profile = StudentProfile::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        // Recalculate profile completion
        $profile->update(['profile_completion' => $profile->calculateCompletion()]);

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Deadline reminders page.
     */
    public function deadlines()
    {
        $user = Auth::user();

        if (!$user->canFeature('has_deadline_alerts')) {
            return redirect()->route('pricing')
                ->with('upgrade_prompt', ['required' => 'pro', 'message' => 'Deadline Alerts require a Pro plan.']);
        }

        $upcoming = $user->deadlineReminders()
            ->where('is_completed', false)
            ->where('deadline_date', '>=', now()->toDateString())
            ->get();

        $past = $user->deadlineReminders()
            ->where('deadline_date', '<', now()->toDateString())
            ->orWhere('is_completed', true)
            ->latest('deadline_date')
            ->take(10)
            ->get();

        return view('dashboard.deadlines', compact('upcoming', 'past'));
    }

    /**
     * Mark all notifications as read.
     */
    public function markNotificationsRead()
    {
        Auth::user()->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Show pricing page with all active plans.
     */
    public function index()
    {
        $plans = Plan::active()->get();
        $user  = Auth::user();
        $currentPlan = $user ? $user->currentPlan() : null;

        return view('subscription.pricing', compact('plans', 'currentPlan'));
    }

    /**
     * Show checkout / upgrade page for a specific plan.
     */
    public function checkout(Plan $plan)
    {
        $user = Auth::user();

        if ($user->hasPlan($plan->slug)) {
            return redirect()->route('pricing')
                ->with('info', 'You are already on this plan or higher.');
        }

        return view('subscription.checkout', compact('plan'));
    }

    /**
     * Handle manual / demo subscription (without real payment gateway).
     * In production, this would be replaced by a Stripe webhook.
     */
    public function subscribe(Request $request, Plan $plan)
    {
        $request->validate([
            'billing_cycle' => 'required|in:monthly,yearly',
        ]);

        $user = Auth::user();

        // Cancel any existing active subscription
        Subscription::where('user_id', $user->id)
            ->whereIn('status', ['active', 'trialing'])
            ->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        // Create new subscription
        $periodDays = $request->billing_cycle === 'yearly' ? 365 : 30;

        Subscription::create([
            'user_id'              => $user->id,
            'plan_id'              => $plan->id,
            'status'               => $plan->isFree() ? 'active' : 'trialing',
            'billing_cycle'        => $request->billing_cycle,
            'payment_method'       => 'manual',
            'trial_ends_at'        => $plan->isFree() ? null : now()->addDays(14),
            'current_period_start' => now(),
            'current_period_end'   => now()->addDays($periodDays),
        ]);

        return redirect()->route('dashboard')
            ->with('success', "🎉 Welcome to {$plan->name}! Enjoy your new features.");
    }

    /**
     * Cancel the current active subscription.
     */
    public function cancel(Request $request)
    {
        $user = Auth::user();

        $sub = $user->activeSubscription();

        if (!$sub) {
            return redirect()->route('dashboard')->with('info', 'No active subscription found.');
        }

        $sub->update([
            'status'       => 'cancelled',
            'cancelled_at' => now(),
            'ends_at'      => $sub->current_period_end, // Grace until end of billing period
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Subscription cancelled. You can use the platform until ' . $sub->current_period_end?->format('M d, Y') . '.');
    }

    /**
     * Show billing history.
     */
    public function billing()
    {
        $user    = Auth::user();
        $invoices = $user->invoices()->with('subscription.plan')->paginate(10);
        $sub      = $user->activeSubscription();

        return view('subscription.billing', compact('invoices', 'sub'));
    }
}

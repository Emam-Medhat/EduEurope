<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Checks if the authenticated user has a sufficient plan
 * to access the requested route.
 *
 * Usage in routes:
 *   ->middleware('subscription:pro')       // requires Pro or Elite
 *   ->middleware('subscription:elite')     // requires Elite only
 *   ->middleware('feature:has_ai_matcher') // requires specific feature flag
 */
class CheckSubscription
{
    public function handle(Request $request, Closure $next, string $required = 'pro'): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admins bypass all subscription checks
        if ($user->isAdmin()) {
            return $next($request);
        }

        if (!$user->hasPlan($required)) {
            // Determine what upgrade is needed
            $currentPlan = $user->currentPlan();

            if ($request->expectsJson()) {
                return response()->json([
                    'error'    => 'subscription_required',
                    'message'  => "This feature requires the {$required} plan.",
                    'upgrade'  => route('pricing'),
                ], 403);
            }

            return redirect()->route('pricing')
                ->with('upgrade_prompt', [
                    'required' => $required,
                    'current'  => $currentPlan->slug,
                    'message'  => "Upgrade to " . ucfirst($required) . " to access this feature.",
                ]);
        }

        return $next($request);
    }
}

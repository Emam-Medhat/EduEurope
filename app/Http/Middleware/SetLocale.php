<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Get locale from query parameter first (highest priority)
        $locale = $request->get('locale');
        
        // If no query parameter, check session
        if (!$locale) {
            $locale = Session::get('locale');
        }
        
        // If still no locale, check browser preference
        if (!$locale && $request->header('Accept-Language')) {
            $locale = $this->parseAcceptLanguage($request->header('Accept-Language'));
        }
        
        // Default to app locale
        if (!$locale) {
            $locale = config('app.locale', 'en');
        }

        // Validate and set locale immediately
        if (in_array($locale, ['en', 'ar'])) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        } else {
            // Fallback to default if invalid locale
            $locale = config('app.locale', 'en');
            App::setLocale($locale);
            Session::put('locale', $locale);
        }

        return $next($request);
    }

    /**
     * Parse Accept-Language header to get preferred language
     */
    private function parseAcceptLanguage($header)
    {
        $languages = [];
        foreach (explode(',', $header) as $lang) {
            $parts = explode(';', $lang);
            $locale = trim($parts[0]);
            $quality = isset($parts[1]) ? (float) str_replace('q=', '', $parts[1]) : 1.0;
            $languages[$locale] = $quality;
        }

        arsort($languages);
        $preferred = array_keys($languages);
        
        // Check if Arabic is preferred
        foreach ($preferred as $locale) {
            if (strpos($locale, 'ar') === 0) {
                return 'ar';
            }
            if (strpos($locale, 'en') === 0) {
                return 'en';
            }
        }

        return config('app.locale', 'en');
    }
}

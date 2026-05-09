<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;

class TranslationHelper
{
    private static $translations = [];
    
    /**
     * Get translation from JSON files
     */
    public static function translate($key, $replace = [], $locale = null)
    {
        // Handle case where arguments are swapped or locale is passed as second arg
        if (is_string($replace)) {
            $locale = $replace;
            $replace = [];
        }

        // Check URL parameter first, then session, then app locale
        $locale = $locale ?: request()->get('locale', session('locale', app()->getLocale()));
        
        // Debug logging
        \Log::info('TranslationHelper::translate - Key: ' . $key . ', Locale: ' . $locale . ', Session: ' . session('locale') . ', App Locale: ' . app()->getLocale() . ', Request Locale: ' . request()->get('locale'));
        
        // If $locale is still an array (e.g. from a call that passed an array as 2nd arg)
        if (is_array($locale)) {
            $replace = $locale;
            $locale = app()->getLocale();
        }
        
        // Load translations if not already loaded
        if (!isset(self::$translations[$locale])) {
            self::loadTranslations($locale);
        }
        
        // Navigate nested keys like "navbar.countries"
        $keys = explode('.', $key);
        $translation = self::$translations[$locale];
        
        foreach ($keys as $k) {
            if (is_array($translation) && isset($translation[$k])) {
                $translation = $translation[$k];
            } else {
                return $key; // Return key if not found
            }
        }
        
        // Replace placeholders
        foreach ($replace as $placeholder => $value) {
            $translation = str_replace(':' . $placeholder, $value, $translation);
        }
        
        return $translation;
    }
    
    /**
     * Load translations from JSON file
     */
    private static function loadTranslations($locale)
    {
        $path = base_path("lang/{$locale}.json");
        
        if (File::exists($path)) {
            $content = File::get($path);
            self::$translations[$locale] = json_decode($content, true) ?? [];
        } else {
            self::$translations[$locale] = [];
        }
    }
    
    /**
     * Get all translations for a locale
     */
    public static function getTranslations($locale = null)
    {
        $locale = $locale ?: session('locale', app()->getLocale());
        return self::$translations[$locale] ?? [];
    }
}

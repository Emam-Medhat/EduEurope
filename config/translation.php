<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Translation Loader
    |--------------------------------------------------------------------------
    |
    | Laravel's translation loader is responsible for loading translation
    | strings from your translation files. The default loader will load
    | strings from PHP files, but you may customize this behavior.
    |
    */

    'loader' => 'file',

    /*
    |--------------------------------------------------------------------------
    | Translation Path
    |--------------------------------------------------------------------------
    |
    | Here you may specify the path where your translation files are located.
    | The default path is "resources/lang", but you may change this to any
    | location that is convenient for your application.
    |
    */

    'path' => resource_path('lang'),

    /*
    |--------------------------------------------------------------------------
    | JSON Translation Files
    |--------------------------------------------------------------------------
    |
    | Here you may specify whether you want to use JSON translation files
    | for your application. JSON files are useful for JavaScript applications
    | or when you want to store translations in a single file.
    |
    */

    'json' => true,

    /*
    |--------------------------------------------------------------------------
    | Fallback Locale
    |--------------------------------------------------------------------------
    |
    | The fallback locale determines the locale that will be used when the
    | current locale is not available. You may change this value to any
    | locale that you wish to use as your fallback.
    |
    */

    'fallback_locale' => 'en',
];

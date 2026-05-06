<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Translation\TranslationServiceProvider as LaravelTranslationServiceProvider;

class TranslationServiceProvider extends LaravelTranslationServiceProvider
{
    /**
     * Register the translation line loader.
     *
     * @return void
     */
    protected function registerLoader()
    {
        $this->app->singleton('translation.loader', function ($app) {
            return new \Illuminate\Translation\FileLoader(
                $app['files'],
                $app['path.lang']
            );
        });
    }

    /**
     * Register the translation manager.
     *
     * @return void
     */
    protected function registerManager()
    {
        $this->app->singleton('translator', function ($app) {
            $loader = $app['translation.loader'];
            
            // When using the "translation" namespace, we need to load the
            // language files from the "lang" directory.
            $locale = $app['config']['app.locale'];
            
            $translator = new \Illuminate\Translation\Translator(
                $loader,
                $locale
            );
            
            $translator->setFallback($app['config']['app.fallback_locale']);
            
            return $translator;
        });
    }
}

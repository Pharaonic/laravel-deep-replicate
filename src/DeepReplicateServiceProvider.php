<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\DeepReplicate;

use Illuminate\Support\ServiceProvider;
use Pharaonic\Laravel\DeepReplicate\Engine\Messages;

final class DeepReplicateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DeepReplicator::class);
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', Messages::TRANSLATION_NAMESPACE);

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../resources/lang' => lang_path('vendor/'.Messages::TRANSLATION_NAMESPACE),
            ], ['pharaonic', 'laravel-deep-replicate', 'pharaonic-translations', 'deep-replicate-translations']);
        }
    }
}

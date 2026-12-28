<?php

declare(strict_types=1);

namespace Themes\Elephas\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider del tema Elephas (ADR-014).
 *
 * Come in Two, a runtime le viste sono servite dal namespace `pub_theme`
 * registrato da Xot/Cms; il namespace `elephas` resta alias esplicito.
 * Front office Folio + Volt: nessun Http/Controllers nel tema.
 */
class ThemeServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'elephas');
        $this->loadTranslationsFrom(__DIR__.'/../../lang', 'elephas');
        foreach (['layout', 'header', 'footer', 'card', 'cta'] as $component) {
            Blade::component('elephas::components.'.$component, 'elephas-'.$component);
        }
    }
}

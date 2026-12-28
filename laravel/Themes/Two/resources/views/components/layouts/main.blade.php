@props([
    'title' => '',
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <x-pub_theme::ui.cookie-bar-space />
    <x-cms::head :title="$title !== '' ? $title : null" theme-color="#0f2b46" />
    <body class="antialiased font-sans bg-white text-gray-900" @if(isset($beforeMain)) data-fixed-header @endif>
        <a href="#main-content" class="skip-link sr-only">{{ __('pub_theme::navigation.actions.skip_to_main.label') }}</a>

        {{-- Qui, nel suo posto definitivo, e non spostata dallo script a fine pagina: quel salto valeva CLS 0,24 (issue #449). --}}
        @if(\Modules\Gdpr\Datas\GdprData::make()->cookie_banner_on)
            @include('cookie-consent::index', ['inFlow' => true])
        @endif

        @if(isset($beforeMain))
            {!! $beforeMain !!}
        @endif

        <main id="main-content" role="main" tabindex="-1" @class(['pt-[var(--site-header-h)]' => isset($beforeMain)])>
            {!! $slot ?? '' !!}
        </main>

        @if(isset($afterMain))
            {!! $afterMain !!}
        @endif

        @livewireScripts
        {{-- Solo le pagine con un widget Filament (components/auth/shell) riempiono questo stack. --}}
        @stack('filament-scripts')
        @vite(['resources/js/app.js'], 'themes/Two')
    </body>
</html>

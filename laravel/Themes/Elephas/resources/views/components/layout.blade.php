{{-- Tema Elephas layout — scaffold locale, DA VERIFICARE su clone (asset Vite, registrazione componenti).
     Design audit: meta description/theme-color/favicon, main tabindex=-1 per skip-link. --}}
@props(['title' => null, 'current' => '', 'description' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — '.__('pub_theme::theme.app_name') : __('pub_theme::theme.app_name') }}</title>
    <meta name="description" content="{{ $description ?? __('pub_theme::theme.meta_description') }}">
    <meta name="theme-color" content="#00565e">
    {{-- Favicon/logo binario Elephas da landare: niente link a file assente (404). --}}
    {{-- Build tema: manifest public_html/themes/Elephas/manifest.json via symlink. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'], 'themes/Elephas')
    @livewireStyles
</head>
<body>
    <a class="skip-link" href="#contenuto">{{ __('pub_theme::theme.skip_to_content') }}</a>
    <x-pub_theme::header :current="$current" />
    <main id="contenuto" tabindex="-1">
        {{ $slot }}
    </main>
    <x-pub_theme::footer />
    @livewireScripts
</body>
</html>

<?php

declare(strict_types=1);

use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\preg_match_all;
use function Safe\realpath;

/*
 * BO-26 (story 0021, issue #448): Tailwind 4 rileva da solo le classi solo dentro Themes/Two. Le pagine pubbliche disegnano
 * anche viste dei moduli (head di Cms, barra cookie di Gdpr, condivisione di Seo, accesso di User) e i JSON dei contenuti:
 * senza le loro `@source` una ricompilazione toglie quelle classi dal CSS e il sito cambia aspetto senza errori.
 * Elenco ricavato dalle viste renderizzate dalle pagine pubbliche (debugbar) e verificato con il confronto pixel prima/dopo.
 */
function twoAppCss(): string
{
    return file_get_contents(dirname(__DIR__, 2).'/resources/css/app.css');
}

/**
 * @return list<string>
 */
function twoAppCssSources(): array
{
    $matches = [];
    preg_match_all("/^@source\s+'([^']+)';/m", twoAppCss(), $matches);

    return array_values($matches[1]);
}

dataset('front office sources outside the theme', [
    'Cms head (ogni pagina)' => ['Modules/Cms/resources/views/components/head.blade.php'],
    'Cms page (blocchi)' => ['Modules/Cms/resources/views/components/page.blade.php'],
    'Gdpr barra cookie' => ['Modules/Gdpr/resources/views/cookie-consent'],
    'Seo condivisione articoli' => ['Modules/Seo/resources/views/components'],
    'User pagine di accesso' => ['Modules/User/resources/views/pages/auth'],
    'User widget di accesso' => ['Modules/User/resources/views/filament/widgets/auth'],
    'JSON dei contenuti' => ['config/local/techplanner/database/content'],
]);

test('app.css declares an existing @source for each module view the front office renders', function (string $path): void {
    $laravel = realpath(dirname(__DIR__, 4));
    $cssDir = dirname(__DIR__, 2).'/resources/css';
    $resolved = array_map(static fn (string $source): string => realpath($cssDir.'/'.$source), twoAppCssSources());

    expect($resolved)->toContain(realpath($laravel.'/'.$path));
})->with('front office sources outside the theme');

test('app.css does not scan the Filament panel views, which have their own theme.css', function (): void {
    foreach (twoAppCssSources() as $source) {
        expect($source)->not->toContain('/app/Filament')
            ->and($source)->not->toMatch('#resources/views/filament/?$#');
    }
});

test('gray and primary utilities use the Filament palette variables like the previous build', function (): void {
    $css = twoAppCss();

    foreach ([50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950] as $shade) {
        expect($css)->toContain("--color-gray-{$shade}: var(--gray-{$shade});")
            ->and($css)->toContain("--color-primary-{$shade}: var(--primary-{$shade});");
    }
});

test('the manifest points to built files for the site css and the panel theme', function (): void {
    $public = dirname(__DIR__, 2).'/public';
    /** @var array<string, array{file: string}> $manifest */
    $manifest = json_decode(file_get_contents($public.'/manifest.json'), true);

    foreach (['resources/css/app.css', 'resources/css/filament/admin/theme.css', 'resources/js/app.js'] as $entry) {
        expect($manifest)->toHaveKey($entry)
            ->and($public.'/'.$manifest[$entry]['file'])->toBeFile();
    }
});

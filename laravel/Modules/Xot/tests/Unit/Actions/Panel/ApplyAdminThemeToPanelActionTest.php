<?php

declare(strict_types=1);

use Filament\Panel;
use Illuminate\Support\Facades\File;
use Modules\Xot\Actions\Panel\ApplyAdminThemeToPanelAction;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * Tema finto in public_html/themes/<nome>: ogni test ne crea uno suo e lo toglie.
 *
 * @param  array<array-key, mixed>|null  $manifest
 */
function adminThemeFixture(?array $manifest): string
{
    $name = 'TestAdminTheme'.bin2hex(random_bytes(4));
    if ($manifest !== null) {
        File::ensureDirectoryExists(public_path('themes/'.$name));
        File::put(public_path('themes/'.$name.'/manifest.json'), json_encode($manifest, JSON_THROW_ON_ERROR));
    }

    return $name;
}

afterEach(function (): void {
    foreach (File::directories(public_path('themes')) as $dir) {
        if (is_string($dir) && str_starts_with(basename($dir), 'TestAdminTheme')) {
            File::deleteDirectory($dir);
        }
    }
});

it('leaves the panel on the Filament stylesheet when the domain declares no admin theme', function (?string $theme): void {
    $panel = app(ApplyAdminThemeToPanelAction::class)->execute(Panel::make()->id('t'), $theme);

    Assert::assertNull((fn () => $this->viteTheme)->call($panel));
})->with(['null' => [null], 'vuoto' => ['']])->group('XOT-ADM-THEME-INV-1');

it('does not break the panel when the declared theme is not built yet', function (?array $manifest): void {
    $theme = adminThemeFixture($manifest);

    $panel = app(ApplyAdminThemeToPanelAction::class)->execute(Panel::make()->id('t'), $theme);

    Assert::assertNull((fn () => $this->viteTheme)->call($panel));
})->with([
    'senza manifest' => [null],
    'manifest senza la voce del tema' => [['resources/js/app.js' => ['file' => 'assets/app.js']]],
])->group('XOT-ADM-THEME-INV-2');

it('compiles the panel with the theme built in public_html/themes/<adm_theme>', function (): void {
    $theme = adminThemeFixture([ApplyAdminThemeToPanelAction::ENTRY => ['file' => 'assets/theme.css', 'isEntry' => true]]);

    $panel = app(ApplyAdminThemeToPanelAction::class)->execute(Panel::make()->id('t'), $theme);

    Assert::assertSame(ApplyAdminThemeToPanelAction::ENTRY, (fn () => $this->viteTheme)->call($panel));
    Assert::assertSame('themes/'.$theme, (fn () => $this->viteThemeBuildDirectory)->call($panel));
})->group('XOT-ADM-THEME-INV-3');

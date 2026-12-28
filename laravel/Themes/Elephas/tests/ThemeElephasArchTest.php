<?php

declare(strict_types=1);

// Guardie architetturali tema Elephas (da eseguire nel base con Pest).
// Verificato 0 finché la suite non gira sull'app reale.

it('dichiara il tema Elephas in theme.json', function (): void {
    $theme = json_decode((string) file_get_contents(__DIR__.'/../theme.json'), true);
    expect($theme['name'])->toBe('Elephas')
        ->and($theme['providers'])->toContain('Themes\\Elephas\\Providers\\ThemeServiceProvider');
});

it('non contiene Http/Controllers (front Folio+Volt)', function (): void {
    expect(is_dir(__DIR__.'/../app/Http/Controllers'))->toBeFalse();
});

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

it('agenda e scheda leggono dati reali TechPlanner con policy, niente righe sintetiche', function (): void {
    foreach (['agenda', 'scheda-cliente'] as $page) {
        $blade = (string) file_get_contents(__DIR__.'/../resources/views/pages/'.$page.'.blade.php');
        expect($blade)->toContain("can('viewAny'")
            ->and($blade)->not->toContain('agenda_rows')
            ->and($blade)->not->toContain('scheda_rows');
    }
    $agenda = (string) file_get_contents(__DIR__.'/../resources/views/pages/agenda.blade.php');
    expect($agenda)->toContain('Control::query()');
});

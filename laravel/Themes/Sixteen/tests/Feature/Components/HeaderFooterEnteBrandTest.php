<?php

declare(strict_types=1);

use Tests\TestCase;

/*
 * Istanza di un ente (laraxot/module_fixcity_fila5#278, ADR Fixcity 0007): con config('ente.name') e
 * config('ente.logo') header e footer mostrano nome e stemma a colori dell'ente; senza, restano marchio e logo del CMS.
 */

uses(TestCase::class);

it('shows the authority name and coloured coat of arms when the tenant has them', function (string $section): void {
    config()->set('ente', ['name' => 'Comune di Borgo Prova', 'logo' => '/storage/cities/logos/it-borgo-prova.svg']);

    $html = view('pub_theme::components.sections.'.$section.'.v1')->render();

    expect($html)
        ->toContain('Comune di Borgo Prova')
        ->toContain('/storage/cities/logos/it-borgo-prova.svg')
        ->toContain('fc-brand-mark--color')
        ->not->toContain('brightness(0) invert(1)');
})->with(['header', 'footer']);

it('keeps the CMS brand on the platform site, where the ente data are empty', function (string $section): void {
    config()->set('ente', ['name' => '', 'logo' => '']);

    $html = view('pub_theme::components.sections.'.$section.'.v1')->render();

    expect($html)
        ->toContain('FixCity')
        ->not->toContain('fc-brand-mark--color');
})->with(['header', 'footer']);

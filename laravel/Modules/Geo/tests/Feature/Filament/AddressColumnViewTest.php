<?php

declare(strict_types=1);

use Modules\Geo\Tests\TestCase;

uses(TestCase::class);

/*
 * BO-16 (audit back office, issue #448): la vista della colonna indirizzo stampa con {!! !!} per i <br/>; le parti
 * dell'indirizzo arrivano dal database e vanno escapate. La cella di Filament e' nowrap: il contenuto deve andare a capo.
 */

/** @param  array<string, string>  $record */
function renderAddressColumn(array $record): string
{
    return view('geo::filament.tables.columns.address', ['getRecord' => static fn (): array => $record])->render();
}

it('escapa le parti dell\'indirizzo e mantiene gli a capo di full_address', function (): void {
    $html = renderAddressColumn(['full_address' => 'Via <b>Roma</b> 1 - 35100 Padova']);

    expect($html)->toContain('Via &lt;b&gt;Roma&lt;/b&gt; 1<br/>35100 Padova')
        ->not->toContain('<b>Roma</b>')
        ->toContain('whitespace-normal');
})->group('BO-16');

it('escapa anche i campi singoli quando manca full_address', function (): void {
    $html = renderAddressColumn(['address' => 'Via "Dante" <i>2</i>', 'city' => 'Verona']);

    expect($html)->toContain('Via &quot;Dante&quot; &lt;i&gt;2&lt;/i&gt;, Verona')
        ->not->toContain('<i>2</i>');
})->group('BO-16');

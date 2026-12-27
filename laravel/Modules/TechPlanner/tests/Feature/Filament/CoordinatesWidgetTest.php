<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Session;
use Modules\Notify\Filament\Tables\Columns\ContactColumn;
use Modules\TechPlanner\Filament\Resources\ClientResource\Tables\ClientsTable;
use Modules\TechPlanner\Filament\Widgets\CoordinatesWidget;
use Modules\TechPlanner\Tests\TestCase;

use function Pest\Livewire\livewire;

uses(TestCase::class);

/*
 * BO-16 (audit back office, issue #448): il widget «Posizione di riferimento» della lista clienti mostrava
 * latitudine e longitudine «0» (un punto nel golfo di Guinea) e due campi senza etichetta visibile; la colonna
 * «Contatto» con le email lunghe usciva dalla tabella a 1440 px.
 */

beforeEach(function (): void {
    app()->setLocale('it');
});

it('lascia vuoti i campi finche\' non c\'e\' un punto di partenza salvato', function (): void {
    Session::forget(['user_latitude', 'user_longitude']);

    livewire(CoordinatesWidget::class)
        ->assertSet('latitude', null)
        ->assertSet('longitude', null)
        ->assertSeeHtml('for="coordinates-latitude"')
        ->assertSeeHtml('for="coordinates-longitude"')
        ->assertSee('Latitudine')
        ->assertSee('Longitudine')
        ->assertDontSee('fi-sr-only', escape: false);
})->group('BO-16');

it('mostra il punto di partenza salvato in sessione', function (): void {
    Session::put('user_latitude', 45.4064);
    Session::put('user_longitude', 11.8768);

    livewire(CoordinatesWidget::class)
        ->assertSet('latitude', '45.4064')
        ->assertSet('longitude', '11.8768');
})->group('BO-16');

it('salva le coordinate valide e rifiuta quelle mancanti', function (): void {
    Session::forget(['user_latitude', 'user_longitude']);

    livewire(CoordinatesWidget::class)
        ->call('updateCoordinates')
        ->assertNotDispatched('sort-by-distance');

    livewire(CoordinatesWidget::class)
        ->set('latitude', '45.4')
        ->set('longitude', '11.9')
        ->call('updateCoordinates')
        ->assertDispatched('sort-by-distance');

    expect(Session::get('user_latitude'))->toBe(45.4)
        ->and(Session::get('user_longitude'))->toBe(11.9);
})->group('BO-16');

it('da\' alla colonna dei contatti una larghezza minima, cosi\' le email vanno a capo dentro la tabella', function (): void {
    $column = (new ClientsTable())->getTableColumns()['contacts'];

    expect($column)->toBeInstanceOf(ContactColumn::class)
        ->and($column->getExtraCellAttributes())->toBe(['style' => 'min-width: 16rem']);
})->group('BO-16');

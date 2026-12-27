<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Modules\TechPlanner\Filament\Resources\ClientResource;
use Modules\TechPlanner\Filament\Resources\ClientResource\Tables\ClientsTable;
use Modules\TechPlanner\Filament\Resources\ControlResource;
use Modules\TechPlanner\Filament\Resources\DeviceResource;
use Modules\TechPlanner\Filament\Resources\LegalRepresentativeResource;
use Modules\TechPlanner\Filament\Resources\MedicalDirectorResource;
use Modules\TechPlanner\Filament\Resources\PhoneCallResource\Tables\PhoneCallsTable;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * Correzioni dell'audit UI/UX del back office (docs/audits/ui-ux-back-office.md): ogni test nomina il problema
 * che si vedeva nel pannello prima della correzione.
 */

function tpPanel(): Panel
{
    $panel = Filament::getPanel('techplanner::admin');
    if (! $panel instanceof Panel) {
        throw new RuntimeException('Pannello techplanner::admin non registrato');
    }

    return $panel;
}

it('turns on global search, unsaved-changes alerts and database notifications in the TechPlanner panel', function (): void {
    $panel = tpPanel();

    expect($panel->getGlobalSearchProvider())->not->toBeNull()
        ->and($panel->getGlobalSearchKeyBindings())->toContain('ctrl+k')
        ->and($panel->hasUnsavedChangesAlerts())->toBeTrue()
        ->and($panel->hasDatabaseNotifications())->toBeTrue();
})->group('BO-01');

it('makes clients, devices and contacts findable from the global search', function (): void {
    // canGloballySearch() chiede anche canAccess() (utente autenticato): qui basta che gli attributi ci siano,
    // senza attributi Filament esclude la risorsa dalla ricerca.
    expect(ClientResource::getGloballySearchableAttributes())->toContain('company_name', 'vat_number', 'city')
        ->and(DeviceResource::getGloballySearchableAttributes())->toContain('tube_serial', 'client.company_name')
        ->and(MedicalDirectorResource::getGloballySearchableAttributes())->toBe(['name', 'email', 'phone'])
        ->and(LegalRepresentativeResource::getGloballySearchableAttributes())->toBe(['name', 'email', 'phone']);
})->group('BO-01');

it('titles a client search result by company name, falling back to the name, with city and phone as details', function (): void {
    $client = new Client(['name' => 'Bellin', 'company_name' => 'Studio Bellin S.r.l.']);
    $client->forceFill(['city' => 'Padova', 'phone' => '049 000 0101']);

    expect(ClientResource::getGlobalSearchResultTitle($client))->toBe('Studio Bellin S.r.l.')
        ->and(array_values(ClientResource::getGlobalSearchResultDetails($client)))->toBe(['Padova', '049 000 0101'])
        ->and(ClientResource::getGlobalSearchResultTitle(new Client(['name' => 'Bellin'])))->toBe('Bellin');
})->group('BO-01');

it('labels controls in Italian and files them under daily work, not under a raw "techplanner" group', function (): void {
    app()->setLocale('it');

    expect(ControlResource::getModelLabel())->toBe('Controllo')
        ->and(ControlResource::getPluralModelLabel())->toBe('Controlli')
        ->and(ControlResource::getNavigationGroup())->toBe('Lavoro quotidiano');
})->group('BO-03');

it('shows the control detail labels in Italian instead of humanized column names', function (): void {
    app()->setLocale('it');

    expect(__('techplanner::control_infolist.fields.client.company_name.label'))->toBe('Cliente')
        ->and(__('techplanner::control_infolist.fields.next_control_date.label'))->toBe('Prossimo controllo')
        ->and(__('techplanner::control.fields.client.company_name.label'))->toBe('Cliente');
})->group('BO-03');

it('formats phone call durations as minutes and seconds instead of raw seconds', function (mixed $seconds, string $expected): void {
    expect(PhoneCallsTable::formatDuration($seconds))->toBe($expected);
})->with([
    'meno di un minuto' => [45, '45 s'],
    'minuti tondi' => [120, '2 min'],
    'minuti e secondi' => [245, '4 min 5 s'],
    'stringa numerica dal db' => ['240', '4 min'],
    'vuoto' => [null, '—'],
])->group('BO-04');

it('shows the call direction as a translated badge, keeping unknown legacy values readable', function (): void {
    app()->setLocale('it');
    $column = (new PhoneCallsTable())->getTableColumns()['call_type'];
    if (! $column instanceof TextColumn) {
        throw new RuntimeException('call_type deve essere una TextColumn');
    }

    expect($column->isBadge())->toBeTrue()
        ->and(array_keys((new PhoneCallsTable())->getTableFilters()))->toContain('call_type');
})->group('BO-04');

it('puts the company name first in the clients table and gives the distance a placeholder', function (): void {
    $columns = (new ClientsTable())->getTableColumns();

    expect(array_key_first($columns))->toBe('company_name')
        ->and(array_slice(array_keys($columns), 0, 5))->toBe(['company_name', 'activity', 'distance', 'address', 'contacts'])
        ->and($columns['distance']->getPlaceholder())->toBe('—');
})->group('BO-07');

it('keeps TechPlanner table filters above the table but collapsed', function (): void {
    $layout = (new ReflectionMethod(ClientsTable::class, 'getTableFiltersLayout'))->invoke(new ClientsTable());

    expect($layout)->toBe(FiltersLayout::AboveContentCollapsible);
})->group('BO-08');

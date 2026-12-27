<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Illuminate\Contracts\Support\Htmlable;
use Modules\TechPlanner\Filament\Resources\AppointmentResource;
use Modules\TechPlanner\Filament\Resources\ClientResource;
use Modules\TechPlanner\Filament\Resources\ContactMessageResource;
use Modules\TechPlanner\Filament\Resources\ControlResource;
use Modules\TechPlanner\Filament\Resources\DeviceResource;
use Modules\TechPlanner\Filament\Resources\LegalOfficeResource;
use Modules\TechPlanner\Filament\Resources\LegalRepresentativeResource;
use Modules\TechPlanner\Filament\Resources\MailTemplateResource;
use Modules\TechPlanner\Filament\Resources\MedicalDirectorResource;
use Modules\TechPlanner\Filament\Resources\PhoneCallResource;
use Modules\TechPlanner\Tests\TestCase;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
use Modules\Xot\Filament\Resources\XotBaseResource;

uses(TestCase::class);

/*
 * BO-17 (audit back office, issue #448): Filament compone «Nuovo :label» e mette in maiuscolo ogni parola
 * («Nuovo Chiamata», «Nuovo Sede Legale», «Richieste Dal Sito»); due liste mostravano solo «Nuovo», un'altra «Crea».
 * Ogni risorsa dichiara il pulsante e il titolo nel proprio file lang, con il genere giusto.
 */

beforeEach(function (): void {
    app()->setLocale('it');
});

function createButtonLabel(string $resource): ?string
{
    if (! is_subclass_of($resource, XotBaseResource::class)) {
        throw new RuntimeException("{$resource} non e' una XotBaseResource");
    }
    $page = $resource::getPages()['index']->getPage();
    $actions = (new ReflectionMethod($page, 'getHeaderActions'))->invoke(new $page());
    if (! is_array($actions)) {
        throw new RuntimeException('getHeaderActions deve restituire un array');
    }

    // Le pagine LangBase (modelli e-mail) rinominano le azioni del padre in `parent_*`.
    $create = $actions['create'] ?? $actions['parent_create'] ?? null;

    $label = $create instanceof Action ? $create->getLabel() : null;

    return is_string($label) ? $label : null;
}

function createPageTitle(string $resource): string
{
    if (! is_subclass_of($resource, XotBaseResource::class)) {
        throw new RuntimeException("{$resource} non e' una XotBaseResource");
    }
    $page = new ($resource::getPages()['create']->getPage())();
    if (! $page instanceof XotBaseCreateRecord) {
        throw new RuntimeException('La pagina create deve estendere XotBaseCreateRecord');
    }
    $title = $page->getTitle();

    return $title instanceof Htmlable ? $title->toHtml() : $title;
}

it('dice «Nuovo …» o «Nuova …» col genere del modello, sul pulsante e nel titolo della pagina', function (string $resource, string $expected): void {
    expect(createButtonLabel($resource))->toBe($expected)
        ->and(createPageTitle($resource))->toBe($expected);
})->with([
    'cliente' => [ClientResource::class, 'Nuovo cliente'],
    'chiamata' => [PhoneCallResource::class, 'Nuova chiamata'],
    'sede legale' => [LegalOfficeResource::class, 'Nuova sede legale'],
    'apparecchio' => [DeviceResource::class, 'Nuovo apparecchio'],
    'appuntamento' => [AppointmentResource::class, 'Nuovo appuntamento'],
    'controllo' => [ControlResource::class, 'Nuovo controllo'],
    'direttore sanitario' => [MedicalDirectorResource::class, 'Nuovo direttore sanitario'],
    'rappresentante legale' => [LegalRepresentativeResource::class, 'Nuovo rappresentante legale'],
    'modello e-mail' => [MailTemplateResource::class, 'Nuovo modello e-mail'],
])->group('BO-17');

it('non mette in maiuscolo ogni parola dei titoli in italiano', function (): void {
    expect(ContactMessageResource::getTitleCasePluralModelLabel())->toBe('Richieste dal sito')
        ->and(LegalOfficeResource::getTitleCasePluralModelLabel())->toBe('Sedi legali')
        ->and(MedicalDirectorResource::getTitleCaseModelLabel())->toBe('Direttore sanitario');
})->group('BO-17');

it('mantiene il maiuscolo a ogni parola in inglese, dove e\' la convenzione', function (): void {
    app()->setLocale('en');

    expect(LegalOfficeResource::hasTitleCaseModelLabel())->toBeTrue();
})->group('BO-17');

it('ignora le chiavi non tradotte e i segnaposto scritti da AutoLabelAction', function (): void {
    expect(ClientResource::getTranslatedText('actions.create.label'))->toBe('Nuovo cliente')
        ->and(ClientResource::getTranslatedText('actions.chiave_che_non_esiste.label'))->toBeNull();
})->group('BO-17');

<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\ContactMessage;
use Modules\TechPlanner\Models\Device;
use Modules\TechPlanner\Models\DeviceVerification;
use Modules\TechPlanner\Models\Event;
use Modules\TechPlanner\Models\LegalOffice;
use Modules\TechPlanner\Models\LegalRepresentative;
use Modules\TechPlanner\Models\Location;
use Modules\TechPlanner\Models\MedicalDirector;
use Modules\TechPlanner\Models\PhoneCall;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * Le factory chiedevano colonne inesistenti (`title` su events, `address` su locations, `device_type`, `power_kv`,
 * `call_date`, `verified_by`...): `create()` falliva e non si potevano preparare dati demo né test. Ogni attributo di
 * ogni factory deve esistere nella tabella creata dalle migrazioni vere, e il record si deve poter salvare.
 */

beforeEach(function (): void {
    $this->useIsolatedTechPlannerConnection();
    foreach ([
        'TechPlanner' => [
            '2024_12_26_000008_create_client_table.php',
            '2019_12_12_000005_create_appointments_table.php',
            '2019_12_12_000012_create_machines_table.php',
            '2026_11_05_220000_create_device_table.php',
            '2026_11_05_220010_create_device_verifications_table.php',
            '2024_12_26_000000_create_phone_call_table.php',
            '2026_11_05_220020_create_medical_directors_table.php',
            '2024_12_26_230220_create_legal_representatives_table.php',
            '2024_12_26_230221_create_legal_offices_table.php',
            '2026_11_01_000000_create_contact_messages_table.php',
            // Event e Location estendono Model (connessione predefinita, SQLite di test): la transazione del test
            // annulla anche il DDL.
            '2024_12_26_225356_create_event_table.php',
        ],
        'Geo' => ['2022_11_02_044205_create_locations_table.php'],
    ] as $module => $files) {
        foreach ($files as $file) {
            $loaded = require base_path("Modules/{$module}/database/migrations/{$file}");
            if (! is_object($loaded) || ! method_exists($loaded, 'up')) {
                throw new RuntimeException("Migrazione non valida: {$file}");
            }
            $loaded->up();
        }
    }
});

dataset('tp-factories', [
    'clienti' => [static fn (): Factory => Client::factory()],
    'apparecchi' => [static fn (): Factory => Device::factory()],
    'verifiche' => [static fn (): Factory => DeviceVerification::factory()],
    'chiamate' => [static fn (): Factory => PhoneCall::factory()],
    'direttori sanitari' => [static fn (): Factory => MedicalDirector::factory()],
    'rappresentanti legali' => [static fn (): Factory => LegalRepresentative::factory()],
    'sedi legali' => [static fn (): Factory => LegalOffice::factory()],
    'messaggi di contatto' => [static fn (): Factory => ContactMessage::factory()],
    'eventi' => [static fn (): Factory => Event::factory()],
    'luoghi' => [static fn (): Factory => Location::factory()],
]);

/** @return Factory<Model> */
function tpFactory(Closure $makeFactory): Factory
{
    $factory = $makeFactory();
    if (! $factory instanceof Factory) {
        throw new RuntimeException('Il dataset deve restituire una factory.');
    }

    return $factory;
}

it('asks only for columns that exist in the real table', function (Closure $factory): void {
    $model = tpFactory($factory)->makeOne();
    $columns = Schema::connection($model->getConnectionName())->getColumnListing($model->getTable());

    expect(array_diff(array_keys($model->getAttributes()), $columns))->toBe([]);
})->with('tp-factories');

it('saves a record through the factory', function (Closure $factory): void {
    $model = tpFactory($factory)->createOne();

    expect($model->exists)->toBeTrue()
        ->and($model->newQuery()->whereKey($model->getKey())->exists())->toBeTrue();
})->with('tp-factories');

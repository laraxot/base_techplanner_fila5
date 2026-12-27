<?php

declare(strict_types=1);

use Modules\TechPlanner\Database\Seeders\DemoTechPlannerSeeder;
use Modules\TechPlanner\Models\Appointment;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\ContactMessage;
use Modules\TechPlanner\Models\Control;
use Modules\TechPlanner\Models\Device;
use Modules\TechPlanner\Models\DeviceVerification;
use Modules\TechPlanner\Models\LegalOffice;
use Modules\TechPlanner\Models\PhoneCall;
use Modules\TechPlanner\Tests\TestCase;

uses(TestCase::class);

/*
 * I dati demo servono a screenshot, manuali e prove del pannello: mai in produzione (contengono un mondo inventato che
 * si mescolerebbe ai clienti veri) e rieseguibili senza duplicare righe.
 */

beforeEach(function (): void {
    $this->useIsolatedTechPlannerConnection();
    foreach ([
        '2024_12_26_000008_create_client_table.php',
        '2026_12_14_000000_add_sdi_code_to_clients_table.php',
        '2026_12_14_000001_add_website_to_clients_table.php',
        '2026_12_14_000002_add_is_banned_to_clients_table.php',
        '2019_12_12_000005_create_appointments_table.php',
        '2026_11_06_100000_add_workflow_fields_to_appointments_table.php',
        '2026_11_19_000000_add_duration_minutes_to_appointments_table.php',
        '2019_12_12_000012_create_machines_table.php',
        '2026_11_05_220000_create_device_table.php',
        '2026_11_05_220010_create_device_verifications_table.php',
        '2024_12_26_000000_create_phone_call_table.php',
        '2026_11_05_220020_create_medical_directors_table.php',
        '2024_12_26_230220_create_legal_representatives_table.php',
        '2024_12_26_230221_create_legal_offices_table.php',
        '2026_11_06_000000_create_controls_table.php',
        '2026_11_01_000000_create_contact_messages_table.php',
    ] as $file) {
        $loaded = require dirname(__DIR__, 2).'/database/migrations/'.$file;
        if (! is_object($loaded) || ! method_exists($loaded, 'up')) {
            throw new RuntimeException("Migrazione non valida: {$file}");
        }
        $loaded->up();
    }
});

afterEach(function (): void {
    app()->detectEnvironment(static fn (): string => 'testing');
});

/**
 * Come `db:seed`: `__invoke()` applica WithoutModelEvents del seeder (niente osservatori né Updater).
 */
function tpRunDemoSeeder(): void
{
    (new DemoTechPlannerSeeder())->setContainer(app())->__invoke();
}

/** @return array<string, int> */
function tpDemoCounts(): array
{
    return [
        'clients' => Client::query()->count(),
        'devices' => Device::query()->count(),
        'verifications' => DeviceVerification::query()->count(),
        'controls' => Control::query()->count(),
        'appointments' => Appointment::query()->count(),
        'phone_calls' => PhoneCall::query()->count(),
        'contact_messages' => ContactMessage::query()->count(),
        'legal_offices' => LegalOffice::query()->count(),
    ];
}

it('refuses to run outside local and testing, before writing anything', function (): void {
    app()->detectEnvironment(static fn (): string => 'production');

    expect(static fn () => (new DemoTechPlannerSeeder())->run())
        ->toThrow(RuntimeException::class, 'production');
    expect(Client::query()->count())->toBe(0);
});

it('creates Veneto studios with devices, due controls, appointments and calls', function (): void {
    (new DemoTechPlannerSeeder())->run();

    expect(tpDemoCounts())->toBe([
        'clients' => 8,
        'devices' => 20,
        'verifications' => 20,
        'controls' => 28,
        'appointments' => 19,
        'phone_calls' => 16,
        'contact_messages' => 2,
        'legal_offices' => 8,
    ]);
    expect(Client::query()->where('region', '!=', 'Veneto')->exists())->toBeFalse()
        ->and(Control::query()->whereDate('next_control_date', '<', today())->exists())->toBeTrue()
        ->and(Control::query()->whereDate('next_control_date', '>', today()->addDays(30))->exists())->toBeTrue()
        ->and(Appointment::query()->whereDate('date', today())->count())->toBe(3);
});

it('is idempotent: a second run updates the same rows', function (): void {
    (new DemoTechPlannerSeeder())->run();
    $first = tpDemoCounts();

    (new DemoTechPlannerSeeder())->run();

    expect(tpDemoCounts())->toBe($first);
});

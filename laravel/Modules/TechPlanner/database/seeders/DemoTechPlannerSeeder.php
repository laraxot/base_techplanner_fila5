<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Modules\TechPlanner\Enums\AppointmentStatusEnum;
use Modules\TechPlanner\Enums\ContactMessageStatusEnum;
use Modules\TechPlanner\Enums\ControlTypeEnum;
use Modules\TechPlanner\Enums\PhoneCallEnum;
use Modules\TechPlanner\Models\Appointment;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\ContactMessage;
use Modules\TechPlanner\Models\Control;
use Modules\TechPlanner\Models\Device;
use Modules\TechPlanner\Models\DeviceVerification;
use Modules\TechPlanner\Models\LegalOffice;
use Modules\TechPlanner\Models\LegalRepresentative;
use Modules\TechPlanner\Models\MedicalDirector;
use Modules\TechPlanner\Models\PhoneCall;
use RuntimeException;

use function Safe\preg_replace;

/**
 * Dati demo di TechPlanner per sviluppo, screenshot e manuali: studi in Veneto, apparecchi da verificare, controlli
 * con scadenze (scaduti, in scadenza, in regola), appuntamenti di oggi e dei prossimi giorni, telefonate.
 *
 * Solo in `local` e `testing`: altrove si rifiuta con un'eccezione, prima di scrivere qualunque riga. Nomi, partite IVA,
 * telefoni ed email sono inventati (domini `example.test`, REQ-38).
 *
 * Idempotente: ogni riga ha una chiave naturale stabile (partita IVA, matricola, tipo di controllo, nota demo) e
 * viene aggiornata, non duplicata. Le date sono relative a oggi e si riallineano a ogni esecuzione.
 *
 * Uso: `php artisan db:seed --class="Modules\TechPlanner\Database\Seeders\DemoTechPlannerSeeder"`.
 */
class DemoTechPlannerSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * @var list<array{vat: string, name: string, activity: string, city: string, province: string, cap: string, street: string, lat: float, lng: float, phone: string, director: string, representative: string}>
     */
    private const array CLIENTS = [
        ['vat' => '04000000011', 'name' => 'Studio Dentistico Bellin', 'activity' => 'Odontoiatrico', 'city' => 'Padova', 'province' => 'PD', 'cap' => '35121', 'street' => 'Via Roma 12', 'lat' => 45.4064, 'lng' => 11.8768, 'phone' => '049 000 0101', 'director' => 'Giulia Bellin', 'representative' => 'Marco Bellin'],
        ['vat' => '04000000029', 'name' => 'Clinica Odontoiatrica Riviera', 'activity' => 'Odontoiatrico', 'city' => 'Venezia Mestre', 'province' => 'VE', 'cap' => '30171', 'street' => 'Corso del Popolo 45', 'lat' => 45.4904, 'lng' => 12.2420, 'phone' => '041 000 0202', 'director' => 'Paolo Zanetti', 'representative' => 'Anna Zanetti'],
        ['vat' => '04000000037', 'name' => 'Ambulatorio Veterinario San Marco', 'activity' => 'Veterinario', 'city' => 'Treviso', 'province' => 'TV', 'cap' => '31100', 'street' => 'Viale della Repubblica 8', 'lat' => 45.6669, 'lng' => 12.2430, 'phone' => '0422 000 303', 'director' => 'Luca Pavan', 'representative' => 'Luca Pavan'],
        ['vat' => '04000000045', 'name' => 'Studio Dentistico Dal Bianco', 'activity' => 'Odontoiatrico', 'city' => 'Vicenza', 'province' => 'VI', 'cap' => '36100', 'street' => 'Contra\' Porti 3', 'lat' => 45.5455, 'lng' => 11.5354, 'phone' => '0444 000 404', 'director' => 'Elena Dal Bianco', 'representative' => 'Stefano Dal Bianco'],
        ['vat' => '04000000052', 'name' => 'Centro Odontoiatrico Arena', 'activity' => 'Odontoiatrico', 'city' => 'Verona', 'province' => 'VR', 'cap' => '37121', 'street' => 'Via Mazzini 20', 'lat' => 45.4384, 'lng' => 10.9916, 'phone' => '045 000 0505', 'director' => 'Francesca Tosi', 'representative' => 'Davide Tosi'],
        ['vat' => '04000000060', 'name' => 'Clinica Veterinaria Euganea', 'activity' => 'Veterinario', 'city' => 'Abano Terme', 'province' => 'PD', 'cap' => '35031', 'street' => 'Via Montegrotto 77', 'lat' => 45.3603, 'lng' => 11.7880, 'phone' => '049 000 0606', 'director' => 'Sara Menegazzo', 'representative' => 'Sara Menegazzo'],
        ['vat' => '04000000078', 'name' => 'Studio Dentistico Piave', 'activity' => 'Odontoiatrico', 'city' => 'San Donà di Piave', 'province' => 'VE', 'cap' => '30027', 'street' => 'Piazza Indipendenza 5', 'lat' => 45.6316, 'lng' => 12.5674, 'phone' => '0421 000 707', 'director' => 'Andrea Furlan', 'representative' => 'Chiara Furlan'],
        ['vat' => '04000000086', 'name' => 'Studio Odontoiatrico Colli Berici', 'activity' => 'Odontoiatrico', 'city' => 'Lonigo', 'province' => 'VI', 'cap' => '36045', 'street' => 'Via Garibaldi 31', 'lat' => 45.3876, 'lng' => 11.3866, 'phone' => '0444 000 808', 'director' => 'Matteo Rigon', 'representative' => 'Matteo Rigon'],
    ];

    /**
     * Apparecchi per cliente: [tipo, marca, modello, kV, mA, giorni alla prossima verifica (negativo = scaduta)].
     *
     * @var list<array{0: string, 1: string, 2: string, 3: float, 4: float, 5: int}>
     */
    private const array DEVICES = [
        ['Endorale', 'Carestream', 'CS 2200', 70.0, 7.0, -20],
        ['Panoramico (OPT)', 'Planmeca', 'ProMax 2D', 84.0, 14.0, 25],
        ['Cone beam (CBCT)', 'Vatech', 'PaX-i3D', 90.0, 12.0, 200],
    ];

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('DemoTechPlannerSeeder: dati demo solo in local o testing, mai in '.app()->environment().'.');
        }

        Model::unguarded(function (): void {
            $today = Carbon::today();

            foreach (self::CLIENTS as $index => $data) {
                $client = $this->seedClient($data);
                $this->seedPeople($client, $data);
                $this->seedDevicesAndControls($client, $index, $today);
                $this->seedAppointments($client, $index, $today);
                $this->seedPhoneCalls($client, $index, $today);
            }

            $this->seedContactMessages();
        });

        $this->command?->info('DemoTechPlannerSeeder: '.count(self::CLIENTS).' studi demo pronti.');
    }

    /**
     * @param  array{vat: string, name: string, activity: string, city: string, province: string, cap: string, street: string, lat: float, lng: float, phone: string, director: string, representative: string}  $data
     */
    private function seedClient(array $data): Client
    {
        $slug = strtolower(preg_replace('/[^a-z]+/i', '', $data['name']));

        return Client::query()->updateOrCreate(['vat_number' => $data['vat']], [
            'name' => $data['name'],
            'company_name' => $data['name'].' S.r.l.',
            'activity' => $data['activity'],
            'address' => $data['street'],
            'route' => $data['street'],
            'city' => $data['city'],
            'locality' => $data['city'],
            'province' => $data['province'],
            'administrative_area_level_2' => $data['province'],
            'region' => 'Veneto',
            'administrative_area_level_1' => 'Veneto',
            'country' => 'Italia',
            'cap' => $data['cap'],
            'postal_code' => $data['cap'],
            'formatted_address' => "{$data['street']}, {$data['cap']} {$data['city']} {$data['province']}, Italia",
            'latitude' => $data['lat'],
            'longitude' => $data['lng'],
            'phone' => $data['phone'],
            'email' => "segreteria@{$slug}.example.test",
            'pec' => "{$slug}@pec.example.test",
            'sdi_code' => 'M5UXCR1',
            'competent_health_unit' => 'ULSS '.$data['province'],
            'business_closed' => false,
            'is_banned' => false,
            'notes' => 'Studio demo (DemoTechPlannerSeeder).',
        ]);
    }

    /**
     * @param  array{vat: string, name: string, activity: string, city: string, province: string, cap: string, street: string, lat: float, lng: float, phone: string, director: string, representative: string}  $data
     */
    private function seedPeople(Client $client, array $data): void
    {
        [$firstName, $lastName] = explode(' ', $data['director'], 2);

        MedicalDirector::query()->updateOrCreate(['client_id' => $client->id], [
            'name' => $data['director'],
            'first_name' => $firstName,
            'last_name' => $lastName,
            'specialization' => $data['activity'] === 'Veterinario' ? 'Medicina veterinaria' : 'Odontoiatria',
            'license_number' => 'ORD-'.$data['province'].'-'.substr($data['vat'], -4),
            'email' => strtolower($firstName.'.'.$lastName).'@example.test',
            'phone' => $data['phone'],
        ]);

        LegalOffice::query()->updateOrCreate(['client_id' => $client->id], [
            'name' => 'Sede legale '.$data['name'],
            'address' => $data['street'],
            'city' => $data['city'],
            'postal_code' => $data['cap'],
            'province' => $data['province'],
            'phone' => $data['phone'],
        ]);

        LegalRepresentative::query()->updateOrCreate(['client_id' => $client->id], [
            'name' => $data['representative'],
            'email' => strtolower(str_replace(' ', '.', $data['representative'])).'@example.test',
            'phone' => $data['phone'],
        ]);
    }

    private function seedDevicesAndControls(Client $client, int $index, Carbon $today): void
    {
        // Un cliente su due ha anche il CBCT: elenchi di lunghezza diversa, come nella realtà.
        $devices = $index % 2 === 0 ? self::DEVICES : array_slice(self::DEVICES, 0, 2);

        foreach ($devices as $position => [$type, $brand, $model, $kv, $ma, $dueInDays]) {
            // Scadenze sfalsate tra clienti: la dashboard mostra scaduti, in scadenza e in regola.
            $due = $today->copy()->addDays($dueInDays + ($index * 9));
            $lastVerification = $due->copy()->subYear();

            $device = Device::query()->updateOrCreate(['serial_number' => sprintf('DEMO-%02d-%d', $index + 1, $position + 1)], [
                'client_id' => $client->id,
                'name' => "{$type} {$brand}",
                'type' => $type,
                'brand' => $brand,
                'model' => $model,
                'kv' => $kv,
                'ma' => $ma,
                'tube_serial' => sprintf('TB%02d%04d', $index + 1, $position + 1),
                'headset_serial' => sprintf('CF%02d%04d', $index + 1, $position + 1),
                'first_verification_date' => $lastVerification->copy()->subYears(2)->toDateString(),
            ]);

            DeviceVerification::query()->updateOrCreate(['device_id' => $device->id, 'verification_type' => 'Periodica'], [
                'verification_date' => $lastVerification->toDateString(),
                'next_verification_date' => $due->toDateString(),
                'result' => $dueInDays < 0 ? 'Conforme con prescrizioni' : 'Conforme',
                'notes' => 'Verifica demo.',
            ]);

            Control::query()->updateOrCreate([
                'client_id' => $client->id,
                'device_id' => $device->id,
                'control_type' => $position === 0 ? ControlTypeEnum::INTRAORAL->value : ControlTypeEnum::RX->value,
            ], [
                'status' => $due->isPast() ? 'da pianificare' : 'eseguito',
                'result' => 'conforme',
                'control_date' => $lastVerification->toDateString(),
                'next_control_date' => $due->toDateString(),
                'notes' => 'Controllo demo.',
            ]);
        }

        Control::query()->updateOrCreate([
            'client_id' => $client->id,
            'device_id' => null,
            'control_type' => ControlTypeEnum::HEALTH_AUTHORIZATION->value,
        ], [
            'status' => 'eseguito',
            'result' => 'conforme',
            'control_date' => $today->copy()->subMonths(10 - $index)->toDateString(),
            'next_control_date' => $today->copy()->addMonths(2 + $index)->toDateString(),
            'notes' => 'Autorizzazione sanitaria demo.',
        ]);
    }

    private function seedAppointments(Client $client, int $index, Carbon $today): void
    {
        $slots = [
            // Oggi per i primi tre clienti: il widget «Appuntamenti di oggi» ha righe.
            'oggi' => [$today->copy()->setTime(9 + $index * 2, 0), AppointmentStatusEnum::CONFIRMED],
            'prossimo' => [$today->copy()->addDays(3 + $index)->setTime(10, 30), AppointmentStatusEnum::SCHEDULED],
            'passato' => [$today->copy()->subDays(20 + $index)->setTime(15, 0), AppointmentStatusEnum::COMPLETED],
        ];

        foreach ($slots as $key => [$date, $status]) {
            if ($key === 'oggi' && $index > 2) {
                continue;
            }

            Appointment::query()->updateOrCreate(['client_id' => $client->id, 'notes' => "Appuntamento demo: {$key}."], [
                'date' => $date,
                'duration_minutes' => 60,
                'status' => $status->value,
                'outcome' => $status === AppointmentStatusEnum::COMPLETED ? 'Verifiche eseguite, rapporto inviato.' : null,
            ]);
        }
    }

    private function seedPhoneCalls(Client $client, int $index, Carbon $today): void
    {
        $calls = [
            'richiesta' => [PhoneCallEnum::INBOUND, 2, 240, 'Richiesta di anticipare la verifica del panoramico.'],
            'promemoria' => [PhoneCallEnum::OUTBOUND, 6, 120, 'Promemoria della scadenza dei controlli.'],
        ];

        foreach ($calls as $key => [$type, $daysAgo, $seconds, $text]) {
            PhoneCall::query()->updateOrCreate(['client_id' => $client->id, 'notes' => "{$text} [demo:{$key}]"], [
                'date' => $today->copy()->subDays($daysAgo + $index)->setTime(11, 15),
                'duration' => $seconds,
                'call_type' => $type->value,
            ]);
        }
    }

    private function seedContactMessages(): void
    {
        $messages = [
            ['Laura Benetti', 'Studio Benetti', 'Odontoiatrico', 'Vorrei un preventivo per la verifica di due endorali.'],
            ['Giorgio Marin', 'Clinica Veterinaria Marin', 'Veterinario', 'Ci serve la relazione per il rinnovo dell\'autorizzazione.'],
        ];

        foreach ($messages as [$name, $studio, $type, $text]) {
            ContactMessage::query()->updateOrCreate(['email' => strtolower(str_replace(' ', '.', $name)).'@example.test'], [
                'name' => $name,
                'studio' => $studio,
                'type' => $type,
                'message' => $text,
                'locale' => 'it',
                'status' => ContactMessageStatusEnum::Pending->value,
                'privacy_accepted_at' => now(),
            ]);
        }
    }
}

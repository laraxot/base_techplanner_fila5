<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\Device;

/** @extends Factory<Device> */
class DeviceFactory extends Factory
{
    protected $model = Device::class;

    /**
     * Colonne reali della tabella `machines` (vedi migrazioni 2019 e 2026_11_05 del modulo).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'type' => $this->faker->randomElement(['Endorale', 'Panoramico (OPT)', 'Cone beam (CBCT)', 'Telecomandato']),
            'brand' => $this->faker->randomElement(['Carestream', 'Planmeca', 'Vatech', 'Durr Dental', 'Cefla MyRay']),
            'model' => strtoupper($this->faker->bothify('??-####')),
            'headset_serial' => $this->faker->unique()->numerify('CF########'),
            'tube_serial' => $this->faker->unique()->numerify('TB########'),
            'kv' => $this->faker->randomFloat(2, 60, 90),
            'ma' => $this->faker->randomFloat(2, 4, 16),
            'serial_number' => $this->faker->unique()->numerify('SN########'),
            'first_verification_date' => $this->faker->dateTimeBetween('-5 years', '-1 year')->format('Y-m-d'),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}

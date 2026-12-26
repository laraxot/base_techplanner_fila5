<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TechPlanner\Models\Device;
use Modules\TechPlanner\Models\DeviceVerification;

/**
 * Class DeviceVerificationFactory.
 */
/** @extends Factory<DeviceVerification> */
class DeviceVerificationFactory extends Factory
{
    protected $model = DeviceVerification::class;

    /**
     * Colonne reali di `device_verifications` (ADR 0005): l'esito sta in `result`.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $verifiedAt = $this->faker->dateTimeBetween('-1 year', 'now');

        return [
            'device_id' => Device::factory(),
            'verification_date' => $verifiedAt->format('Y-m-d'),
            'next_verification_date' => (clone $verifiedAt)->modify('+1 year')->format('Y-m-d'),
            'verification_type' => $this->faker->randomElement(['Periodica', 'Accettazione', 'Straordinaria']),
            'result' => $this->faker->randomElement(['Conforme', 'Conforme con prescrizioni', 'Non conforme']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}

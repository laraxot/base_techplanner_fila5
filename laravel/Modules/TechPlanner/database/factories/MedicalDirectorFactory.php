<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\MedicalDirector;

/**
 * Class MedicalDirectorFactory.
 */
/** @extends Factory<MedicalDirector> */
class MedicalDirectorFactory extends Factory
{
    protected $model = MedicalDirector::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = $this->faker->firstName();
        $lastName = $this->faker->lastName();

        return [
            'client_id' => Client::factory(),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'name' => "{$firstName} {$lastName}",
            'license_number' => $this->faker->unique()->numerify('LIC-######'),
            'specialization' => $this->faker->randomElement(['Odontoiatria', 'Radiologia', 'Medicina veterinaria']),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}

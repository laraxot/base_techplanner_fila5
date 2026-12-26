<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\LegalRepresentative;

/**
 * Class LegalRepresentativeFactory.
 */
/** @extends Factory<LegalRepresentative> */
class LegalRepresentativeFactory extends Factory
{
    protected $model = LegalRepresentative::class;

    /**
     * Colonne reali di `legal_representatives`: il documento è il codice fiscale.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'name' => $this->faker->name(),
            'fiscal_code' => strtoupper($this->faker->unique()->bothify('??????##?##?###?')),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}

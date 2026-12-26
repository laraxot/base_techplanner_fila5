<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\LegalOffice;

/**
 * Class LegalOfficeFactory.
 */
/** @extends Factory<LegalOffice> */
class LegalOfficeFactory extends Factory
{
    protected $model = LegalOffice::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'name' => $this->faker->company(),
            'address' => $this->faker->streetAddress(),
            'city' => $this->faker->city(),
            'postal_code' => $this->faker->postcode(),
            'province' => strtoupper($this->faker->lexify('??')),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}

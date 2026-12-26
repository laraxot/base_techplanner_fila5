<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TechPlanner\Enums\PhoneCallEnum;
use Modules\TechPlanner\Models\Client;
use Modules\TechPlanner\Models\PhoneCall;

/** @extends Factory<PhoneCall> */
class PhoneCallFactory extends Factory
{
    protected $model = PhoneCall::class;

    /**
     * Colonne reali di `phone_calls`: date, duration (secondi), call_type (PhoneCallEnum).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'call_type' => $this->faker->randomElement([PhoneCallEnum::INBOUND->value, PhoneCallEnum::OUTBOUND->value]),
            'duration' => $this->faker->numberBetween(30, 1800),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}

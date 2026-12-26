<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TechPlanner\Models\Location;

/** @extends Factory<Location> */
class LocationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Location::class;

    /**
     * Define the model's default state.
     */
    /**
     * Colonne reali di `locations` (tabella del modulo Geo, migrazione 2022_11_02_044205).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $street = $this->faker->streetAddress();
        $city = $this->faker->city();
        $zip = $this->faker->postcode();

        return [
            'name' => $this->faker->company(),
            'street' => $street,
            'city' => $city,
            'state' => $this->faker->randomElement(['Veneto', 'Friuli-Venezia Giulia', 'Trentino-Alto Adige']),
            'zip' => $zip,
            'formatted_address' => "{$street}, {$zip} {$city}",
            'lat' => (string) $this->faker->latitude(44.8, 46.6),
            'lng' => (string) $this->faker->longitude(10.6, 13.1),
        ];
    }
}

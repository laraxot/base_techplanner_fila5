<?php

declare(strict_types=1);

namespace Modules\TechPlanner\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TechPlanner\Models\Event;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Event::class;

    /**
     * Define the model's default state.
     */
    /**
     * Colonne reali di `events` (migrazione 2024_12_26_225356): name, start_at, end_at, status.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('now', '+1 month');

        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'start_at' => $start,
            'end_at' => (clone $start)->modify('+2 hours'),
            'status' => $this->faker->randomElement(['scheduled', 'completed']),
        ];
    }
}

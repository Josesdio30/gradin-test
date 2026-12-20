<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Courier>
 */
class CourierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'KUR-'.strtoupper(fake()->unique()->bothify('????-####')),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->unique()->numerify('08##########'),
            'level' => fake()->numberBetween(Courier::LEVEL_MIN, Courier::LEVEL_MAX),
            'vehicle_type' => fake()->randomElement(Courier::VEHICLE_TYPES),
            'vehicle_plate' => strtoupper(fake()->bothify('B #### ???')),
            'service_area' => fake()->city(),
            'status' => fake()->randomElement(Courier::STATUSES),
            'registered_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}

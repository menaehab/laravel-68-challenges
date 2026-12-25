<?php

namespace Database\Factories;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trip>
 */
class TripFactory extends Factory
{
    public function definition(): array
    {
        return [
            'station_code' => 'CENTRAL',
            'line' => 'L'.fake()->numberBetween(1, 5),
            'destination' => fake()->city(),
            'departs_at' => fake()->time('H:i'),
        ];
    }
}

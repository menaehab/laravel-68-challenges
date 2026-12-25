<?php

namespace Database\Factories;

use App\Models\PrintOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrintOrder>
 */
class PrintOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'album_name' => fake()->words(3, true),
            'copies' => 2,
            'customer_email' => fake()->safeEmail(),
            'status' => 'received',
            'status_history' => ['received'],
            'printed_at' => null,
            'error' => null,
        ];
    }
}

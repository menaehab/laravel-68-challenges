<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        // TODO: Return valid Plan attributes (name, unique slug, price_cents, interval).
        return [];
    }

    // TODO: Add monthly() and yearly() factory states.
}

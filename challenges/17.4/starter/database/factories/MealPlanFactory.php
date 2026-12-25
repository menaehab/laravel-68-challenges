<?php

namespace Database\Factories;

use App\Models\MealPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MealPlan>
 */
class MealPlanFactory extends Factory
{
    protected $model = MealPlan::class;

    public function definition(): array
    {
        // TODO: Return valid MealPlan defaults (name, unique slug, price_cents, meals_per_week).
        return [];
    }

    // TODO: Add standard() and family() states.
}

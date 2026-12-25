<?php

namespace Database\Factories;

use App\Models\MealSubscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MealSubscription>
 */
class MealSubscriptionFactory extends Factory
{
    protected $model = MealSubscription::class;

    public function definition(): array
    {
        // TODO: Return valid MealSubscription defaults with User::factory() and MealPlan::factory().
        return [];
    }

    // TODO: Add active(), due(), overdue(), paused(), and cancelled() states.
}

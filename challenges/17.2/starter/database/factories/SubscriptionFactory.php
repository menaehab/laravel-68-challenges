<?php

namespace Database\Factories;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        // TODO: Return valid Subscription attributes with User::factory() and Plan::factory().
        return [];
    }

    // TODO: Add active(), trialing(), pastDue(), and cancelled() factory states.
}

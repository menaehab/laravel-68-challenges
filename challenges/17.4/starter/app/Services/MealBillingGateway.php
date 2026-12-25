<?php

namespace App\Services;

use App\Models\MealSubscription;

class MealBillingGateway
{
    public function charge(MealSubscription $subscription): void
    {
        // Default no-op implementation; tests may replace this binding.
    }
}

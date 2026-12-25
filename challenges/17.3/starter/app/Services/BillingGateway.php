<?php

namespace App\Services;

use App\Models\Subscription;

class BillingGateway
{
    public function chargeSubscription(Subscription $subscription): void
    {
        // Default no-op implementation; tests may replace this binding to simulate failures.
    }
}

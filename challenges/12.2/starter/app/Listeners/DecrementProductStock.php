<?php

namespace App\Listeners;

use App\Events\OrderPlaced;

class DecrementProductStock
{
    public function handle(OrderPlaced $event): void
    {
        // TODO: Synchronously decrement the ordered product's stock by $event->order->quantity.
    }
}

<?php

namespace App\Listeners;

use App\Events\OrderPlaced;

// TODO: Implement ShouldQueue so this listener runs asynchronously on the queue.
class SendOrderConfirmationEmail
{
    public function handle(OrderPlaced $event): void
    {
        // TODO: Send OrderConfirmationMail to $event->order->customer_email.
    }
}

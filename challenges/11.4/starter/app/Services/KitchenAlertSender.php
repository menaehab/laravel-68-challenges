<?php

namespace App\Services;

use App\Contracts\NotificationChannel;

class KitchenAlertSender
{
    public function __construct(
        private readonly NotificationChannel $channel,
    ) {}

    public function send(string $orderSummary): array
    {
        return $this->channel->send('kitchen-display', $orderSummary);
    }
}

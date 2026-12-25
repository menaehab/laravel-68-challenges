<?php

namespace App\Services;

use App\Contracts\NotificationChannel;

class ReceiptSender
{
    public function __construct(
        private readonly NotificationChannel $channel,
    ) {}

    public function send(string $email, int $totalCents): array
    {
        return $this->channel->send($email, "Receipt for {$totalCents} cents");
    }
}

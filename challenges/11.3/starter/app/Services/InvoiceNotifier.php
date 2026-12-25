<?php

namespace App\Services;

use App\Contracts\NotificationChannel;

class InvoiceNotifier
{
    public function __construct(
        private readonly NotificationChannel $channel,
    ) {}

    public function channel(): NotificationChannel
    {
        return $this->channel;
    }

    public function notify(string $recipient, string $message): array
    {
        return $this->channel->send($recipient, $message);
    }
}

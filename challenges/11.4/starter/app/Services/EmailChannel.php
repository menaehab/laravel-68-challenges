<?php

namespace App\Services;

use App\Contracts\NotificationChannel;

class EmailChannel implements NotificationChannel
{
    public function channelName(): string
    {
        return 'email';
    }

    public function send(string $recipient, string $message): array
    {
        return ['channel' => $this->channelName(), 'recipient' => $recipient, 'message' => $message];
    }
}

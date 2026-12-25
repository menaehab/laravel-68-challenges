<?php

namespace App\Services;

use App\Contracts\NotificationChannel;

class SmsNotificationChannel implements NotificationChannel
{
    public function channelName(): string
    {
        return 'sms';
    }

    public function send(string $recipient, string $message): array
    {
        return [
            'channel' => $this->channelName(),
            'recipient' => $recipient,
            'message' => $message,
        ];
    }
}

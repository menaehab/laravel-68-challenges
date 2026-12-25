<?php

namespace App\Contracts;

interface NotificationChannel
{
    public function channelName(): string;

    /**
     * @return array{channel: string, recipient: string, message: string}
     */
    public function send(string $recipient, string $message): array;
}

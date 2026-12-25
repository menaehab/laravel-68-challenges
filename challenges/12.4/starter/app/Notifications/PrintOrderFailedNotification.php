<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PrintOrderFailedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly int $printOrderId,
        public readonly string $reason,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Print order #{$this->printOrderId} failed")
            ->line("Your print order #{$this->printOrderId} could not be printed: {$this->reason}");
    }
}

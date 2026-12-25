<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class SendToPrinterJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $printOrderId,
    ) {}

    /**
     * @return list<int>
     */
    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function handle(): void
    {
        // TODO:
        // 1. Load PrintOrder by $this->printOrderId.
        // 2. If already printed ($order->printed_at !== null || $order->status === 'printed'), return immediately.
        // 3. Transition to 'sending', POST to https://printer.example.test/api/print.
        // 4. On 2xx: set printed_at = now() and transition to 'printed'.
        // 5. On 503: release() with backoff delay.
        // 6. On 422: transition to 'failed', save error, and call $this->fail(...).
    }

    public function failed(?Throwable $exception): void
    {
        // TODO: Ensure order status is 'failed' and send PrintOrderFailedNotification
        // to $order->customer_email via Notification::route('mail', ...).
    }
}

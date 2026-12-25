<?php

namespace App\Jobs;

use DateTimeInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Throwable;

class SyncPartnerOrderJob implements ShouldQueue
{
    use Queueable;

    public readonly int $expiresAtTimestamp;

    public function __construct(
        public readonly int $orderId,
        public readonly string $alertEmail = 'ops@example.com',
        ?int $expiresAtTimestamp = null,
    ) {
        $this->expiresAtTimestamp = $expiresAtTimestamp ?? now()->addMinutes(10)->getTimestamp();
    }

    /**
     * @return list<int>
     */
    public function backoff(): array
    {
        // TODO: Return backoff delays [10, 30, 60].
        return [];
    }

    public function retryUntil(): DateTimeInterface
    {
        return Carbon::createFromTimestamp($this->expiresAtTimestamp);
    }

    public function handle(): void
    {
        // TODO:
        // 1. POST to https://partner.example.test/api/orders with ['order_id' => $this->orderId].
        // 2. On 503: fail if now() >= retryUntil(), else release() with the backoff delay for the current attempt.
        // 3. On 422: fail() immediately without releasing.
    }

    public function failed(?Throwable $exception): void
    {
        // TODO: Send PartnerSyncFailedNotification once to $this->alertEmail via Notification::route('mail', ...).
    }
}

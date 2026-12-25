# 12.3 Retry & Backoff

**Topic:** Module 12: Queues, Jobs & Events

## Purpose
Handle partner API failures smartly in a job: retry transient `503` errors with backoff and `retryUntil`, fail permanent `422` errors immediately, and notify once on final failure.

## What You'll Learn
Distinguishing transient vs permanent job errors, using `release()`, `backoff()`, `retryUntil()`, `fail()`, and the `failed()` hook for alerting.

## Idea

Separate transient from permanent errors.

## Statement

A job calls a partner: 503 retries with backoff and `retryUntil`, 422 fails at once, and final failure sends a notification.

## Detailed Contract

### Notification (`App\Notifications\PartnerSyncFailedNotification`)

- Accepts `public readonly int $orderId` and `public readonly string $reason`.
- Delivers via `['mail']`.

### Job (`App\Jobs\SyncPartnerOrderJob implements ShouldQueue`)

- Uses `Queueable` (which includes `InteractsWithQueue`, `Dispatchable`, `SerializesModels`).
- Constructor: `public readonly int $orderId`, `public readonly string $alertEmail = 'ops@example.com'`, `public readonly ?int $expiresAtTimestamp = null` (defaults to `now()->addMinutes(10)->getTimestamp()`).
- `backoff(): array`: returns `[10, 30, 60]` (seconds).
- `retryUntil(): DateTimeInterface`: returns `Carbon::createFromTimestamp($this->expiresAtTimestamp)` (10 minutes from job creation).
- `handle(): void`:
  - Sends `Http::post('https://partner.example.test/api/orders', ['order_id' => $this->orderId])`.
  - On `503`:
    - If `now()->greaterThanOrEqualTo($this->retryUntil())`, fails immediately via `$this->fail(...)` (no retry after the window).
    - Otherwise calculates the delay from `backoff()` for the current attempt (`$delays[min(max(0, $this->attempts() - 1), count($delays) - 1)]`) and calls `$this->release($delay)`.
  - On `422`:
    - Fails immediately on the first attempt via `$this->fail(new \RuntimeException('Permanent partner error (422).'))` (never calls `release()`).
- `failed(?Throwable $exception): void`:
  - Sends **exactly one** `PartnerSyncFailedNotification` via `Notification::route('mail', $this->alertEmail)->notify(new PartnerSyncFailedNotification($this->orderId, $exception?->getMessage() ?? 'Partner sync failed'))`.

## Test Cases

- [ ] 503 releases with the correct delay
- [ ] 422 fails on the first attempt
- [ ] No retry after the window
- [ ] Exactly one notification

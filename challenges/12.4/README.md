# 12.4 Final Challenge: Photo Album Print Shop

**Topic:** Module 12: Queues, Jobs & Events

## Purpose
Build an end-to-end asynchronous print order flow returning `202`, emitting an event, and running an idempotent retryable printer job with failure notifications.

## What You'll Learn
Combining events, queued listeners, job retries, idempotent job execution (no double printing), and terminal failure handling.

## Idea

An order from receipt to printing.

## Statement

A print order returns 202, fires an event, and a job sends it to the printer with retries.

## Detailed Contract

### Schema & Model

- `print_orders` table: `id`, `album_name` (string), `copies` (unsignedInteger), `customer_email` (string), `status` (string, default `'received'`), `status_history` (json, nullable), `printed_at` (timestamp, nullable), `error` (text, nullable), `timestamps`.
- `App\Models\PrintOrder`:
  - Casts `status_history => 'array'`, `printed_at => 'datetime'`.
  - Helper `transitionTo(string $status): void` appends `$status` to `status_history`, updates `status`, and saves.

### Event, Listener, Notification & Job

- `App\Events\PrintOrderReceived`: carries `public readonly PrintOrder $printOrder`.
- `App\Listeners\DispatchPrintJob` (auto-discovered): listens to `PrintOrderReceived` and dispatches `SendToPrinterJob::dispatch($event->printOrder->id)`.
- `App\Notifications\PrintOrderFailedNotification`: delivered via `['mail']`, carries `printOrderId` and `reason`.
- `App\Jobs\SendToPrinterJob implements ShouldQueue`:
  - `backoff(): array` -> `[10, 30, 60]`
  - `handle(): void`:
    1. Loads `PrintOrder::findOrFail($this->printOrderId)`.
    2. **Idempotency**: if `$order->printed_at !== null` or `$order->status === 'printed'`, returns immediately without calling the printer.
    3. Transitions order to `'sending'`.
    4. Sends `Http::post('https://printer.example.test/api/print', ['order_id' => $order->id, 'album_name' => $order->album_name, 'copies' => $order->copies])`.
    5. On `2xx`: sets `printed_at = now()`, saves, and transitions to `'printed'`.
    6. On `503` (transient): calls `$this->release($delay)` using `backoff()`.
    7. On `422` (permanent): transitions to `'failed'`, stores error, calls `$this->fail(...)`.
  - `failed(?Throwable $exception): void`:
    - Marks order `'failed'` if not already `'failed'`, and sends **one** `PrintOrderFailedNotification` to `$order->customer_email` via `Notification::route('mail', $order->customer_email)->notify(...)`.

### Routes (`routes/api.php`)

- `POST /api/print-orders`:
  - Validates `album_name` (`required|string`), `copies` (`required|integer|min:1`), `customer_email` (`required|email`).
  - Creates `PrintOrder` with `status = 'received'`, `status_history = ['received']`.
  - Dispatches `PrintOrderReceived::dispatch($order)` (never calls the printer in the controller).
  - Returns `202 Accepted` JSON: `{"id": <id>, "status": "received"}`.

## Test Cases

- [ ] 202 without calling the printer in the request
- [ ] States occur in order (`received` -> `sending` -> `printed`)
- [ ] Running the job twice does not print twice
- [ ] Permanent failure gives `failed` and a notification

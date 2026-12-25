# 11.3 Contextual Binding

**Topic:** Module 11: Service Container & Dependency Injection

## Purpose
Inject an SMS implementation into `OrderNotifier` and an Email implementation into `InvoiceNotifier` even though both depend on the same `NotificationChannel` interface.

## What You'll Learn
Configuring Laravel contextual binding (`when()->needs()->give()`) and keeping consumer classes decoupled from concrete implementations.

## Idea

An implementation per consumer.

## Statement

`OrderNotifier` gets SMS and `InvoiceNotifier` gets email from the same interface.

## Detailed Contract

### Contract & Implementations

- `App\Contracts\NotificationChannel`:
  - `public function channelName(): string;`
  - `public function send(string $recipient, string $message): array;`
- `App\Services\SmsNotificationChannel implements NotificationChannel`:
  - `channelName()` returns `'sms'`.
  - `send($recipient, $message)` returns `['channel' => 'sms', 'recipient' => $recipient, 'message' => $message]`.
- `App\Services\EmailNotificationChannel implements NotificationChannel`:
  - `channelName()` returns `'email'`.
  - `send($recipient, $message)` returns `['channel' => 'email', 'recipient' => $recipient, 'message' => $message]`.

### Consumers

- `App\Services\OrderNotifier`:
  - Constructor injects `NotificationChannel $channel` (no `new` inside the class).
  - `channel(): NotificationChannel` returns `$this->channel`.
  - `notify(string $recipient, string $message): array` delegates to `$this->channel->send($recipient, $message)`.
- `App\Services\InvoiceNotifier`:
  - Constructor injects `NotificationChannel $channel` (no `new` inside the class).
  - `channel(): NotificationChannel` returns `$this->channel`.
  - `notify(string $recipient, string $message): array` delegates to `$this->channel->send($recipient, $message)`.

### Contextual Bindings (`App\Providers\AppServiceProvider`)

- `$this->app->when(OrderNotifier::class)->needs(NotificationChannel::class)->give(SmsNotificationChannel::class);`
- `$this->app->when(InvoiceNotifier::class)->needs(NotificationChannel::class)->give(EmailNotificationChannel::class);`

## Test Cases

- [ ] Each class gets its own implementation
- [ ] Both send on the correct channel
- [ ] No `new` inside the consumers

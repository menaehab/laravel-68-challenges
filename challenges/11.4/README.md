# 11.4 Final Challenge: Bakery Checkout

**Topic:** Module 11: Service Container & Dependency Injection

## Purpose
Build a checkout flow that resolves payment strategies (`cash`, `card`, `wallet`) at runtime via a factory, reads tax once from settings, and dispatches receipts vs alerts on separate channels.

## What You'll Learn
Combining interface bindings, request-scoped services, contextual bindings, and the Factory pattern inside Laravel's Service Container.

## Idea

Binding, singleton, contextual binding and factory.

## Statement

Checkout picks a payment method by name at run time and reads tax from settings.

## Detailed Contract

### Schema

- `settings` table: `id`, `key` (string, unique), `value` (string), `timestamps`.
  - Uses `tax_rate_percent` (integer percentage, default `10`).

### Container Components

1. **Scoped Singleton**: `App\Services\SettingsService` registered via `$this->app->scoped(SettingsService::class)` so settings are loaded from the database at most **once** per request.
2. **Payment Method Interface & Factory**:
   - `App\Contracts\PaymentMethod` (`name(): string`, `pay(int $totalCents): array`)
   - Concrete implementations: `CashPayment` (`'cash'`), `CardPayment` (`'card'`), `WalletPayment` (`'wallet'`) in `App\Services\Payments`.
   - `App\Services\Payments\PaymentMethodFactory::make(string $method): PaymentMethod` resolves `'cash'`, `'card'`, or `'wallet'` from the container, and throws `InvalidArgumentException` for any unknown name.
3. **Contextual Binding**:
   - `App\Contracts\NotificationChannel` (`channelName(): string`, `send(string $recipient, string $message): array`)
   - `App\Services\EmailChannel` (`'email'`) and `App\Services\SmsChannel` (`'sms'`)
   - `App\Services\ReceiptSender` receives `EmailChannel` via contextual binding.
   - `App\Services\KitchenAlertSender` receives `SmsChannel` via contextual binding.

### Route (`POST /api/bakery/checkout`)

- Request JSON:
  - `subtotal_cents` (required, integer, min: 1)
  - `payment_method` (required, string: `cash`, `card`, or `wallet`) — any other value returns `422`.
  - `customer_email` (required, email)
- Calculates `tax_cents = (int) round($subtotalCents * $taxRate / 100)` and `total_cents = $subtotalCents + $taxCents` using `SettingsService::getInt('tax_rate_percent', 10)`.
- Charges via `PaymentMethodFactory::make($paymentMethod)->pay($totalCents)`.
- Sends receipt via `ReceiptSender` and alert via `KitchenAlertSender`.
- Returns `200` JSON:
  ```json
  {
    "payment_method": "card",
    "subtotal_cents": 1000,
    "tax_cents": 100,
    "total_cents": 1100,
    "receipt_channel": "email",
    "alert_channel": "sms"
  }
  ```

## Test Cases

- [ ] `cash`, `card` and `wallet` each work
- [ ] An unknown name gives 422
- [ ] Settings load once
- [ ] Receipt and alert use different channels

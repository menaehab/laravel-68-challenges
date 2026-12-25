# 11.1 Interface Binding

**Topic:** Module 11: Service Container & Dependency Injection

## Purpose
Define a `PaymentGateway` contract, bind a concrete implementation in the service container, and inject the interface into the payment controller.

## What You'll Learn
Programming to interfaces, binding contracts in `AppServiceProvider`, using constructor dependency injection, and swapping fakes in tests.

## Idea

Bind a contract to an implementation.

## Statement

Create a `PaymentGateway` interface, bind it in a provider and receive it by constructor injection.

## Detailed Contract

### Contract & Implementation

- `App\Contracts\PaymentGateway`:
  - `public function charge(int $amountCents, string $currency = 'USD'): array;`
- `App\Services\StripePaymentGateway implements PaymentGateway`:
  - Returns:
    ```php
    [
        'provider' => 'stripe',
        'amount_cents' => $amountCents,
        'currency' => $currency,
        'status' => 'charged',
    ]
    ```

### Service Provider (`App\Providers\AppServiceProvider`)

- In `register()`, bind `PaymentGateway::class` to `StripePaymentGateway::class`.

### Controller & Route

- `App\Http\Controllers\PaymentController`:
  - Constructor injects `PaymentGateway $gateway` (depends **only** on the interface, not a concrete class).
- `POST /api/payments`:
  - Validates `amount_cents` (`required|integer|min:1`) and `currency` (`sometimes|string|size:3`).
  - Calls `$this->gateway->charge($amountCents, $currency)` and returns `200` JSON with the result.

## Test Cases

- [ ] The container returns the correct class
- [ ] It can be swapped for a fake in tests
- [ ] The controller depends only on the interface

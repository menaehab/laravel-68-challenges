# 14.3 Idempotent Payment

**Topic:** Module 14: Transactions, Locking & Concurrency

## Purpose
Protect `POST /api/payments` with an `Idempotency-Key` header so retries return the original response without double-charging while rejecting mismatched payloads.

## What You'll Learn
Designing idempotency key storage, hashing/comparing request payloads (422 on mismatch), allowing retries after failed attempts, and guarding against concurrent duplicate charges.

**Idea:** A unique key stops duplicates.

**Statement:** `POST /api/payments` with an `Idempotency-Key`.

## Detailed Contract

### Schema & Models
- `payments`: `id`, `user_id` (FK -> `users.id`), `amount` (unsigned integer, cents), `currency` (string 3), `status` (string), `transaction_ref` (string, nullable), `timestamps`.
- `idempotency_keys`: `id`, `key` (unique string), `request_hash` (string 64), `status` (string: `processing`, `completed`, `failed`), `response_status` (unsigned smallint, nullable), `response_body` (json, nullable), `timestamps`.
- `App\Models\Payment`, `App\Models\IdempotencyKey`.
- `App\Services\PaymentGateway`: resolved from the service container with `charge(int $userId, int $amount, string $currency): string`.

### Endpoint
- `POST /api/payments` (`App\Http\Controllers\PaymentController@store`)
- Required header: `Idempotency-Key` (non-empty string; missing -> `422 Unprocessable Entity`).
- Request JSON:
  ```json
  {
    "user_id": 1,
    "amount": 2500,
    "currency": "USD"
  }
  ```
- Behaviour:
  - Compute a deterministic SHA-256 `request_hash` over `['user_id', 'amount', 'currency']`.
  - If the key already exists:
    - If `request_hash` differs -> return `422 Unprocessable Entity` without charging.
    - If `status === 'completed'` -> return the stored `response_status` (`201`) and `response_body` without charging again.
    - If `status === 'processing'` -> return `409 Conflict` without charging again.
    - If `status === 'failed'` -> allow retrying the payment under the same key.
  - When processing a new (or previously failed) key:
    - Claim the key with `status = 'processing'` (using the unique index on `key` / transaction to stop concurrent duplicates).
    - Call `PaymentGateway::charge($userId, $amount, $currency)`.
    - If the gateway throws an exception, mark the key as `status = 'failed'` (so it can be retried) and return `500` / `502`.
    - On success, create the `Payment` record (`status = 'succeeded'`), store `status = 'completed'`, `response_status = 201`, and `response_body` on the `IdempotencyKey`, and return `201 Created`:
      ```json
      {
        "payment": {
          "id": 1,
          "user_id": 1,
          "amount": 2500,
          "currency": "USD",
          "status": "succeeded",
          "transaction_ref": "txn_..."
        }
      }
      ```

## Test Cases
- [ ] Same key twice charges once and returns the same response
- [ ] A failed attempt can be retried
- [ ] Same key with different data gives 422
- [ ] Two parallel requests charge once

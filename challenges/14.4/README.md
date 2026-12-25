# 14.4 Final Challenge: Festival Wallets

**Topic:** Module 14: Transactions, Locking & Concurrency

## Purpose
Build festival wallet top-ups, stall payments, refunds, and wallet-to-wallet transfers with ledger invariants, row locking, idempotency, and deadlock prevention.

## What You'll Learn
Enforcing ledger-sum invariants, preventing double refunds, locking rows in consistent ID order to prevent deadlocks, and combining transactions with idempotency keys.

**Idea:** Transaction, lock and idempotency.

**Statement:** Top up wallets, pay at stalls and refund.

## Detailed Contract

### Schema & Models
- `wallets`: `id`, `user_id` (FK -> `users.id`), `balance` (integer, cents, default `0`), `timestamps`.
- `wallet_movements`: `id`, `wallet_id` (FK -> `wallets.id`), `type` (string: `topup`, `payment`, `refund`, `transfer_in`, `transfer_out`), `amount` (signed integer: positive for credits, negative for debits), `reference_id` (unsignedBigInteger, nullable — e.g. the `payment` movement ID for a refund), `stall_name` (string, nullable), `idempotency_key` (string, nullable), `timestamps`.
- `wallet_idempotency_keys`: `id`, `key` (unique string), `request_hash` (string 64), `response_status` (unsigned smallint), `response_body` (json), `timestamps`.
- Models: `App\Models\Wallet`, `App\Models\WalletMovement`, `App\Models\WalletIdempotencyKey`.

### Endpoints
1. `POST /api/wallets/{wallet}/topup` (`WalletController@topup`)
   - Header: `Idempotency-Key` (optional; when provided, guarantees idempotency).
   - Body: `{ "amount": 5000 }` (integer >= 1).
   - Locks the wallet row inside a transaction, increments `balance`, records a `topup` movement (`+amount`), returns `201 Created` with `{ "wallet_id", "balance", "movement" }`.

2. `POST /api/wallets/{wallet}/pay` (`WalletController@pay`)
   - Header: `Idempotency-Key` (optional; when provided, guarantees idempotency).
   - Body: `{ "amount": 1200, "stall_name": "Taco Truck" }` (`amount` integer >= 1).
   - Locks the wallet row inside a transaction; if `balance < amount`, returns `422 Unprocessable Entity` with no change.
   - Decrements `balance`, records a `payment` movement (`-amount`), returns `201 Created` with `{ "wallet_id", "balance", "movement" }`.

3. `POST /api/wallets/{wallet}/refund` (`WalletController@refund`)
   - Header: `Idempotency-Key` (optional).
   - Body: `{ "payment_movement_id": 12 }`.
   - Locks the wallet row inside a transaction.
   - Verifies the referenced movement belongs to `{wallet}`, has `type = 'payment'`, and has NOT already been refunded (no existing `refund` movement with `reference_id = payment_movement_id`).
   - If already refunded, returns `409 Conflict` (or `422 Unprocessable Entity`) with no change.
   - Credits `balance` by `abs($payment->amount)`, creates a `refund` movement (`+abs($payment->amount)`, `reference_id = $payment->id`), returns `201 Created`.

4. `POST /api/wallets/transfer` (`WalletController@transfer`)
   - Header: `Idempotency-Key` (optional).
   - Body: `{ "from_wallet_id": 1, "to_wallet_id": 2, "amount": 1000 }`.
   - Locks both wallets in **ascending `id` order** (`min($fromId, $toId)` then `max($fromId, $toId)`) inside `DB::transaction()` so opposite transfers (`A -> B` and `B -> A`) never deadlock.
   - Records `transfer_out` (`-amount`) on sender and `transfer_in` (`+amount`) on receiver, returns `201 Created`.

### Invariant
- For every wallet at all times: `wallet.balance === sum(wallet_movements.amount)`.

## Test Cases
- [ ] Sum of movements equals balance
- [ ] Parallel/repeated payments never exceed the balance
- [ ] A repeated key applies once
- [ ] A second refund is rejected
- [ ] Opposite transfers do not deadlock

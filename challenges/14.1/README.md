# 14.1 Safe Transfer

**Topic:** Module 14: Transactions, Locking & Concurrency

## Purpose
Transfer money atomically between two accounts, validating balance inside a transaction, recording a movement, and rolling back completely on any error.

## What You'll Learn
Using `DB::transaction()`, performing balance checks inside the transaction boundary, validating edge cases (zero, negative, same account), and guaranteeing atomic rollbacks.

**Idea:** All or nothing.

**Statement:** Transfer between two accounts, checking the balance inside the transaction.

## Detailed Contract

### Schema & Models
- `accounts`: `id`, `name`, `balance` (integer, cents), `timestamps`.
- `movements`: `id`, `from_account_id` (FK -> `accounts.id`), `to_account_id` (FK -> `accounts.id`), `amount` (unsigned integer, cents), `timestamps`.
- `App\Models\Account`: fillable `['name', 'balance']`.
- `App\Models\Movement`: fillable `['from_account_id', 'to_account_id', 'amount']`.

### Endpoint
- `POST /api/transfers` (`App\Http\Controllers\TransferController@store`)
- Request JSON:
  ```json
  {
    "from_account_id": 1,
    "to_account_id": 2,
    "amount": 500
  }
  ```
- Validation:
  - `from_account_id`: required, integer, exists in `accounts,id`.
  - `to_account_id`: required, integer, exists in `accounts,id`, different from `from_account_id`.
  - `amount`: required, integer, `>= 1`.
  - Any validation failure returns `422 Unprocessable Entity`.
- Transaction rules:
  - Inside `DB::transaction()`, lock both accounts (`lockForUpdate()`) in ascending `id` order.
  - Re-check `$from->balance >= $amount` inside the transaction; if insufficient, return `422 Unprocessable Entity` with no balance changes and no movement created.
  - Debit `$from`, credit `$to`, and create a `Movement` record.
  - If any exception occurs midway, the transaction rolls back completely.
- Response `201 Created`:
  ```json
  {
    "movement": {
      "id": 1,
      "from_account_id": 1,
      "to_account_id": 2,
      "amount": 500
    },
    "from_balance": 500,
    "to_balance": 1500
  }
  ```

## Test Cases
- [ ] Success changes both balances and records a movement
- [ ] Insufficient balance gives 422 with no change
- [ ] An exception midway rolls back
- [ ] Zero, negative or same-account transfer gives 422

# 16.1 Cursor Import

**Topic:** Module 16: External Integrations & Resilience

## Purpose
Build an Artisan command that imports paginated items from a cursor-based external API, upserts by `partner_id`, checkpoints progress, and supports `--max-pages`.

## What You'll Learn
Consuming cursor APIs with Laravel's `Http` client, idempotent upserts, checkpointing to resume after HTTP 500 outages, and returning meaningful CLI exit codes.

**Idea:** A resumable import.

**Statement:** An artisan command walks a cursor API, upserts by `partner_id` and saves a checkpoint.

## Detailed Contract

### Config, Schema & Models
- Config: `config/partner.php` with `base_url` (default `https://partner.example.test/api`).
- Tables & Models:
  - `partner_items` (`App\Models\PartnerItem`): `id`, `partner_id` (unique string), `name`, `price` (unsigned int), `timestamps`.
  - `import_checkpoints` (`App\Models\ImportCheckpoint`): `id`, `name` (unique string), `cursor` (nullable string), `timestamps`.

### Partner API Format
- `GET {base_url}/items` (with optional query param `cursor=<cursor>`).
- Response `200 OK`:
  ```json
  {
    "data": [
      { "partner_id": "p-1", "name": "Widget", "price": 1200 }
    ],
    "next_cursor": "cur_2"
  }
  ```
- When there are no more pages, `next_cursor` is `null`.

### Artisan Command
- Signature: `import:partner-items {--max-pages=}` (`App\Console\Commands\ImportPartnerItemsCommand`)
- Behaviour:
  - Loads existing checkpoint with `name = 'partner_items'`.
  - Loops fetching pages using the current `cursor` (omitting `cursor` when `null`).
  - Upserts each page's items by `partner_id` (`PartnerItem::upsert(...)` or `updateOrCreate`).
  - Saves `next_cursor` to `import_checkpoints` after each successful page.
  - If the API returns an HTTP failure (e.g. `500`), stops immediately, keeps the last saved checkpoint intact, and returns `Command::FAILURE` (`1`).
  - If `--max-pages=N` is reached and `next_cursor` is still non-null, saves `next_cursor` and returns exit code `2` (partial import).
  - When `next_cursor` is `null` (import finished), resets checkpoint `cursor` to `null` and returns `Command::SUCCESS` (`0`).

## Test Cases
- [ ] All pages are read
- [ ] Running twice creates no duplicates
- [ ] After a 500 it resumes from the last checkpoint
- [ ] It stops at `--max-pages` with a clear exit code (`2`)

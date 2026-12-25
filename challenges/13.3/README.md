# 13.3 Resumable Export

**Topic:** Module 13: Query Optimisation & Data Access

## Purpose
Write an Artisan command that streams customers to CSV in primary-key chunks, saves checkpoints, and resumes cleanly after failures without duplicates or skipped rows.

## What You'll Learn
Keyset pagination (`chunkById` / `where('id', '>', $lastId)`), keeping memory flat on large datasets, checkpointing progress, and avoiding offset-pagination row-skip bugs.

**Idea:** Chunked export by primary key.

**Statement:** An artisan command exports CSV, saves the last id and resumes from it.

## Detailed Contract

### Schema & Model
- `customers`: `id`, `name`, `email` (unique), `country`, `timestamps`.
- `App\Models\Customer`: fillable `['name', 'email', 'country']`.

### Artisan Command
- Signature: `export:customers {path} {--checkpoint=} {--chunk=100}`
- Class: `App\Console\Commands\ExportCustomersCommand`
- Behaviour:
  - Exports customers ordered by `id` ascending into a CSV file at `{path}` with header:
    `id,name,email,country`
  - Reads/writes the last exported `id` from the checkpoint file (defaults to `{path}.checkpoint` when `--checkpoint` is omitted).
  - If the checkpoint file does not exist (or is empty), creates/truncates `{path}`, writes the CSV header, and starts from `id > 0`.
  - If the checkpoint file exists with an integer ID `$lastId`, opens `{path}` in append mode (without rewriting the header) and continues from `id > $lastId`.
  - Queries in chunks by primary key (`where('id', '>', $lastId)->orderBy('id')->limit($chunk)`) — never `OFFSET`/`LIMIT` — so deleting rows during export never skips remaining rows.
  - Persists the last exported `id` to the checkpoint file after each chunk.
  - Returns exit code `0` (`Command::SUCCESS`) on completion.

## Test Cases
- [ ] Each row appears once
- [ ] It resumes correctly after a mid-run failure
- [ ] Deleting rows during export skips no others
- [ ] Memory stays flat

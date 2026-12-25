# 12.1 Async Report

**Topic:** Module 12: Queues, Jobs & Events

## Purpose
Offload slow report generation to a queued job: return `202 Accepted` with a report ID and track status transitions (`queued` -> `processing` -> `done` or `failed`).

## What You'll Learn
Dispatching queued jobs, designing asynchronous 202 status-polling APIs, handling job failures cleanly, and asserting dispatches with `Queue::fake()`.

## Idea

Slow work in a job with a status.

## Statement

`POST` returns `202` and an `id`, and status goes `queued`, `processing`, then `done` or `failed`.

## Detailed Contract

### Schema & Model

- `reports` table: `id`, `type` (string), `status` (string, default `'queued'`), `result` (text, nullable), `error` (text, nullable), `timestamps`.
- `App\Models\Report` with `ReportFactory`.

### Service & Job

- `App\Services\ReportGenerator`:
  - `public function generate(Report $report): string` — returns the generated report payload (swappable in tests).
- `App\Jobs\GenerateReportJob implements ShouldQueue`:
  - Accepts `public readonly Report $report`.
  - In `handle(ReportGenerator $generator)`:
    1. Marks `$this->report` as `status = 'processing'`.
    2. Calls `$result = $generator->generate($this->report)`.
    3. Marks `$this->report` as `status = 'done'` with `result = $result`.
  - In `failed(\Throwable $exception)`:
    - Marks `$this->report` as `status = 'failed'` with `error = $exception->getMessage()`.

### Routes (`routes/api.php`)

- `POST /api/reports`:
  - Validates `type` (`required|string`).
  - Creates a `Report` with `status = 'queued'`.
  - Dispatches `GenerateReportJob::dispatch($report)`.
  - Returns `202 Accepted` JSON: `{"id": <id>, "status": "queued"}`.
- `GET /api/reports/{report}`:
  - Returns `200` JSON with `id`, `type`, `status`, `result`, `error`.
  - Unknown report ID returns `404`.

## Test Cases

- [ ] `Queue::fake` confirms dispatch
- [ ] Status is `queued` before running
- [ ] It is `done` after running
- [ ] An exception marks it `failed`
- [ ] Unknown status id gives 404

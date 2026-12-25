# 15.3 Counter Observer

**Topic:** Module 15: Advanced Eloquent & Domain Modelling

## Purpose
Maintain a denormalized `open_tasks_count` column on `Project` automatically via an Eloquent Observer whenever tasks are created, updated, moved, or deleted.

## What You'll Learn
Writing recursion-free Eloquent Observers, handling cross-parent moves (decrement old project, increment new project), and preserving consistency on transaction rollbacks.

**Idea:** A stored counter that stays correct.

**Statement:** An observer updates `open_tasks_count` on a project.

## Detailed Contract

### Schema & Models
- `projects`: `id`, `name`, `open_tasks_count` (unsigned integer, default `0`), `timestamps`.
- `tasks`: `id`, `project_id` (FK -> `projects.id`), `title`, `status` (string: `open` or `done`, default `open`), `timestamps`.
- `App\Models\Project`: fillable `['name', 'open_tasks_count']`, `tasks()` (`HasMany`).
- `App\Models\Task`: fillable `['project_id', 'title', 'status']`, `project()` (`BelongsTo`), observed by `App\Observers\TaskObserver`.

### Observer Rules (`App\Observers\TaskObserver`)
- Register `TaskObserver` on `Task` (via `#[ObservedBy(TaskObserver::class)]` on `Task` or in `AppServiceProvider::boot()`).
- `created`: if `$task->status === 'open'`, increment `open_tasks_count` on `$task->project_id`.
- `deleted`: if `$task->status === 'open'`, decrement `open_tasks_count` on `$task->project_id`.
- `updated`: handle all combinations of `status` change (`open` <-> `done`) and `project_id` change (moving a task between projects):
  - If old state was `open` on old project, decrement old project.
  - If new state is `open` on new project, increment new project.
  - (Skip if neither `status` nor `project_id` changed.)
- Use query-level `Project::whereKey($id)->increment('open_tasks_count')` / `decrement(...)` so:
  - Changes participate in the active DB transaction (rolled back automatically on transaction rollback).
  - No model events re-trigger observer recursion.

## Test Cases
- [ ] Create, delete and status change adjust the count
- [ ] Moving a task updates both projects
- [ ] Rollback restores the count
- [ ] No recursion

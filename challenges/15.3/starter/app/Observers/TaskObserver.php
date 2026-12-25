<?php

namespace App\Observers;

use App\Models\Task;

class TaskObserver
{
    public function created(Task $task): void
    {
        // TODO: Increment project.open_tasks_count if task is open.
    }

    public function updated(Task $task): void
    {
        // TODO: Adjust open_tasks_count on status changes and project moves.
    }

    public function deleted(Task $task): void
    {
        // TODO: Decrement project.open_tasks_count if task was open.
    }
}

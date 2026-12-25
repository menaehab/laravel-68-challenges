<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class CounterObserverTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_delete_and_status_change_adjust_count(): void
    {
        $project = Project::create(['name' => 'Website Redesign']);

        $t1 = Task::create(['project_id' => $project->id, 'title' => 'Wireframes', 'status' => 'open']);
        $t2 = Task::create(['project_id' => $project->id, 'title' => 'QA', 'status' => 'open']);
        $t3 = Task::create(['project_id' => $project->id, 'title' => 'Kickoff', 'status' => 'done']);

        $this->assertSame(2, $project->fresh()->open_tasks_count);

        $t1->update(['status' => 'done']);
        $this->assertSame(1, $project->fresh()->open_tasks_count);

        $t1->update(['status' => 'open']);
        $this->assertSame(2, $project->fresh()->open_tasks_count);

        $t3->delete();
        $this->assertSame(2, $project->fresh()->open_tasks_count);

        $t2->delete();
        $this->assertSame(1, $project->fresh()->open_tasks_count);
    }

    public function test_moving_a_task_updates_both_projects(): void
    {
        $projectA = Project::create(['name' => 'Project A']);
        $projectB = Project::create(['name' => 'Project B']);

        $openTask = Task::create(['project_id' => $projectA->id, 'title' => 'Open Task', 'status' => 'open']);
        $doneTask = Task::create(['project_id' => $projectA->id, 'title' => 'Done Task', 'status' => 'done']);

        $this->assertSame(1, $projectA->fresh()->open_tasks_count);
        $this->assertSame(0, $projectB->fresh()->open_tasks_count);

        $openTask->update(['project_id' => $projectB->id]);
        $this->assertSame(0, $projectA->fresh()->open_tasks_count);
        $this->assertSame(1, $projectB->fresh()->open_tasks_count);

        $doneTask->update(['project_id' => $projectB->id]);
        $this->assertSame(0, $projectA->fresh()->open_tasks_count);
        $this->assertSame(1, $projectB->fresh()->open_tasks_count);

        // Move back while simultaneously closing it.
        $openTask->update(['project_id' => $projectA->id, 'status' => 'done']);
        $this->assertSame(0, $projectA->fresh()->open_tasks_count);
        $this->assertSame(0, $projectB->fresh()->open_tasks_count);
    }

    public function test_rollback_restores_count(): void
    {
        $project = Project::create(['name' => 'Transactional Project']);
        Task::create(['project_id' => $project->id, 'title' => 'Initial', 'status' => 'open']);
        $this->assertSame(1, $project->fresh()->open_tasks_count);

        try {
            DB::transaction(function () use ($project): void {
                Task::create(['project_id' => $project->id, 'title' => 'Rolled back', 'status' => 'open']);
                $this->assertSame(2, $project->fresh()->open_tasks_count);
                throw new RuntimeException('Abort transaction');
            });
        } catch (RuntimeException) {
            // Expected rollback
        }

        $this->assertSame(1, $project->fresh()->open_tasks_count);
    }

    public function test_no_recursion_on_updates(): void
    {
        $project = Project::create(['name' => 'No Recursion']);
        $task = Task::create(['project_id' => $project->id, 'title' => 'Task 1', 'status' => 'open']);

        $updatedEventCount = 0;
        Task::updated(function () use (&$updatedEventCount): void {
            $updatedEventCount++;
        });

        try {
            $task->update(['title' => 'Renamed Task']);
            $task->update(['status' => 'done']);
        } finally {
            Task::flushEventListeners();
        }

        $this->assertSame(2, $updatedEventCount);
        $this->assertSame(0, $project->fresh()->open_tasks_count);
    }
}

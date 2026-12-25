<?php

namespace Tests\Feature;

use App\Jobs\GenerateReportJob;
use App\Models\Report;
use App\Services\ReportGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class AsyncReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_queue_fake_confirms_dispatch_and_status_is_queued_before_running(): void
    {
        Queue::fake();

        $response = $this->postJson('/api/reports', ['type' => 'revenue']);

        $response->assertStatus(202)
            ->assertJsonStructure(['id', 'status'])
            ->assertJson(['status' => 'queued']);

        $reportId = $response->json('id');

        Queue::assertPushed(
            GenerateReportJob::class,
            fn (GenerateReportJob $job) => $job->report->id === $reportId
        );

        $this->getJson("/api/reports/{$reportId}")
            ->assertOk()
            ->assertJson([
                'id' => $reportId,
                'status' => 'queued',
            ]);
    }

    public function test_status_is_done_after_running(): void
    {
        $response = $this->postJson('/api/reports', ['type' => 'inventory'])
            ->assertStatus(202);

        $reportId = $response->json('id');

        $this->getJson("/api/reports/{$reportId}")
            ->assertOk()
            ->assertJson([
                'id' => $reportId,
                'status' => 'done',
            ]);

        $this->assertNotEmpty(Report::find($reportId)->result);
    }

    public function test_exception_marks_report_failed(): void
    {
        $this->app->instance(ReportGenerator::class, new class extends ReportGenerator
        {
            public function generate(Report $report): string
            {
                throw new RuntimeException('Report engine crashed');
            }
        });

        $report = Report::factory()->create(['type' => 'broken', 'status' => 'queued']);

        try {
            GenerateReportJob::dispatchSync($report);
        } catch (RuntimeException) {
            // Expected when running synchronously.
        }

        $this->getJson("/api/reports/{$report->id}")
            ->assertOk()
            ->assertJson([
                'id' => $report->id,
                'status' => 'failed',
            ]);

        $this->assertStringContainsString('Report engine crashed', (string) $report->fresh()->error);
    }

    public function test_unknown_status_id_gives_404(): void
    {
        $this->getJson('/api/reports/999999')->assertNotFound();
    }
}

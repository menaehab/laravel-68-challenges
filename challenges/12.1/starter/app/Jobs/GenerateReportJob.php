<?php

namespace App\Jobs;

use App\Models\Report;
use App\Services\ReportGenerator;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class GenerateReportJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Report $report,
    ) {}

    public function handle(ReportGenerator $generator): void
    {
        // TODO: Update status to 'processing', call $generator->generate($this->report),
        // then update status to 'done' and store result.
    }

    public function failed(Throwable $exception): void
    {
        // TODO: Update status to 'failed' and store $exception->getMessage() in error.
    }
}

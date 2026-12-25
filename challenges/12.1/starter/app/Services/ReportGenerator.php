<?php

namespace App\Services;

use App\Models\Report;

class ReportGenerator
{
    public function generate(Report $report): string
    {
        return "Generated {$report->type} report #{$report->id}";
    }
}

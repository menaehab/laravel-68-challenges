<?php

namespace App\Services;

class GradeReportService
{
    /**
     * Group grades by class then subject with stable sorted keys.
     *
     * @param  array<int, array{student: string, class: string, subject: string, score: int|float}>  $grades
     * @param  array<int, string>  $subjects
     * @return array<string, array<string, array{count: int, average: float}>>
     */
    public function generate(array $grades, array $subjects): array
    {
        // TODO: Group grades by class and subject, ensure every subject exists, sort keys, compute count & average.
        return [];
    }
}

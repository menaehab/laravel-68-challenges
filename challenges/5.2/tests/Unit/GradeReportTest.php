<?php

namespace Tests\Unit;

use App\Services\GradeReportService;
use Tests\TestCase;

class GradeReportTest extends TestCase
{
    public function test_keys_are_ordered_and_stable(): void
    {
        $service = new GradeReportService();

        $grades = [
            ['student' => 'Omar', 'class' => '10-B', 'subject' => 'Science', 'score' => 80],
            ['student' => 'Sara', 'class' => '10-A', 'subject' => 'Math', 'score' => 95],
        ];

        $report = $service->generate($grades, ['Science', 'Art', 'Math']);

        $this->assertSame(['10-A', '10-B'], array_keys($report));
        $this->assertSame(['Art', 'Math', 'Science'], array_keys($report['10-A']));
        $this->assertSame(['Art', 'Math', 'Science'], array_keys($report['10-B']));
    }

    public function test_subject_without_grades_has_zero_count_and_average(): void
    {
        $service = new GradeReportService();

        $grades = [
            ['student' => 'Laila', 'class' => '10-A', 'subject' => 'Math', 'score' => 88],
        ];

        $report = $service->generate($grades, ['Math', 'History']);

        $this->assertSame(['count' => 0, 'average' => 0.0], $report['10-A']['History']);
        $this->assertSame(['count' => 1, 'average' => 88.0], $report['10-A']['Math']);
    }

    public function test_averages_are_correct(): void
    {
        $service = new GradeReportService();

        $grades = [
            ['student' => 'Ali', 'class' => '10-A', 'subject' => 'Math', 'score' => 91],
            ['student' => 'Nour', 'class' => '10-A', 'subject' => 'Math', 'score' => 85],
            ['student' => 'Tarek', 'class' => '10-A', 'subject' => 'Math', 'score' => 95],
        ];

        $report = $service->generate($grades, ['Math']);

        $this->assertSame(3, $report['10-A']['Math']['count']);
        $this->assertSame(90.33, $report['10-A']['Math']['average']);
    }

    public function test_input_order_does_not_change_result(): void
    {
        $service = new GradeReportService();

        $gradesA = [
            ['student' => 'Ali', 'class' => '10-B', 'subject' => 'Science', 'score' => 70],
            ['student' => 'Mona', 'class' => '10-A', 'subject' => 'Math', 'score' => 90],
            ['student' => 'Hany', 'class' => '10-A', 'subject' => 'Math', 'score' => 80],
            ['student' => 'Dina', 'class' => '10-B', 'subject' => 'Math', 'score' => 100],
        ];

        $gradesB = array_reverse($gradesA);

        $reportA = $service->generate($gradesA, ['Science', 'Math', 'History']);
        $reportB = $service->generate($gradesB, ['History', 'Math', 'Science']);

        $this->assertSame($reportA, $reportB);
    }
}

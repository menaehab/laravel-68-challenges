<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrolment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ComputedListingTest extends TestCase
{
    use RefreshDatabase;

    private function seedCourseWithEnrolments(string $title, string $slug, int $studentCount, ?Carbon $latestAt = null): Course
    {
        $course = Course::create([
            'title' => $title,
            'slug' => $slug,
        ]);

        for ($i = 0; $i < $studentCount; $i++) {
            $user = User::factory()->create();
            Enrolment::create([
                'course_id' => $course->id,
                'user_id' => $user->id,
                'enrolled_at' => ($latestAt ?? now())->copy()->subHours($studentCount - 1 - $i),
            ]);
        }

        return $course;
    }

    public function test_sorting_is_correct_across_all_pages(): void
    {
        $this->seedCourseWithEnrolments('Course A', 'course-a', 1, Carbon::parse('2026-01-01 10:00:00'));
        $this->seedCourseWithEnrolments('Course B', 'course-b', 5, Carbon::parse('2026-01-05 10:00:00'));
        $this->seedCourseWithEnrolments('Course C', 'course-c', 3, Carbon::parse('2026-01-03 10:00:00'));
        $this->seedCourseWithEnrolments('Course D', 'course-d', 4, Carbon::parse('2026-01-04 10:00:00'));
        $this->seedCourseWithEnrolments('Course E', 'course-e', 2, Carbon::parse('2026-01-02 10:00:00'));

        $page1 = $this->getJson('/api/courses?sort=students_count&direction=desc&per_page=2&page=1')
            ->assertOk();
        $page2 = $this->getJson('/api/courses?sort=students_count&direction=desc&per_page=2&page=2')
            ->assertOk();
        $page3 = $this->getJson('/api/courses?sort=students_count&direction=desc&per_page=2&page=3')
            ->assertOk();

        $allCounts = array_merge(
            array_column($page1->json('data'), 'students_count'),
            array_column($page2->json('data'), 'students_count'),
            array_column($page3->json('data'), 'students_count'),
        );

        $this->assertSame([5, 4, 3, 2, 1], $allCounts);

        $this->getJson('/api/courses?sort=invalid_column')->assertStatus(422);
    }

    public function test_course_without_students_shows_zero_and_null(): void
    {
        Course::create([
            'title' => 'Empty Course',
            'slug' => 'empty-course',
        ]);

        $response = $this->getJson('/api/courses')->assertOk();
        $course = $response->json('data.0');

        $this->assertSame(0, $course['students_count']);
        $this->assertNull($course['latest_enrolment_at']);
    }

    public function test_enrolments_are_not_loaded_into_memory(): void
    {
        $this->seedCourseWithEnrolments('Course 1', 'course-1', 4);
        $this->seedCourseWithEnrolments('Course 2', 'course-2', 3);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $response = $this->getJson('/api/courses')->assertOk();
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        foreach ($queries as $query) {
            $sql = strtolower($query['query']);
            $this->assertDoesNotMatchRegularExpression(
                '/^select\s+.*\s+from\s+[`"\[]?enrolments[`"\]]?/i',
                $sql,
                'Enrolments must be aggregated via subqueries/joins, not loaded into memory.'
            );
        }

        $this->assertArrayNotHasKey('enrolments', $response->json('data.0'));
    }

    public function test_fixed_query_count(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $this->seedCourseWithEnrolments("Small {$i}", "small-{$i}", 2);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->getJson('/api/courses?per_page=10')->assertOk();
        $smallCount = count(DB::getQueryLog());

        for ($i = 1; $i <= 15; $i++) {
            $this->seedCourseWithEnrolments("Large {$i}", "large-{$i}", 3);
        }

        DB::flushQueryLog();
        $this->getJson('/api/courses?per_page=10')->assertOk();
        $largeCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertSame($smallCount, $largeCount);
        $this->assertLessThanOrEqual(2, $largeCount);
    }
}

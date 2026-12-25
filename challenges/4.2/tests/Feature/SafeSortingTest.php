<?php

namespace Tests\Feature;

use App\Models\JobListing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SafeSortingTest extends TestCase
{
    use RefreshDatabase;

    public function test_ascending_and_descending_order_are_correct(): void
    {
        JobListing::create(['title' => 'Mid Dev', 'city' => 'NYC', 'type' => 'full-time', 'salary' => 90000]);
        JobListing::create(['title' => 'Junior Dev', 'city' => 'NYC', 'type' => 'full-time', 'salary' => 60000]);
        JobListing::create(['title' => 'Senior Dev', 'city' => 'NYC', 'type' => 'full-time', 'salary' => 130000]);

        $asc = $this->getJson('/api/jobs?sort=salary&direction=asc');
        $asc->assertStatus(200);
        $this->assertSame([60000, 90000, 130000], array_column($asc->json(), 'salary'));

        $desc = $this->getJson('/api/jobs?sort=salary&direction=desc');
        $desc->assertStatus(200);
        $this->assertSame([130000, 90000, 60000], array_column($desc->json(), 'salary'));

        $byTitle = $this->getJson('/api/jobs?sort=title&direction=asc');
        $byTitle->assertStatus(200);
        $this->assertSame(['Junior Dev', 'Mid Dev', 'Senior Dev'], array_column($byTitle->json(), 'title'));
    }

    public function test_disallowed_sort_returns_422(): void
    {
        $this->getJson('/api/jobs?sort=password')
            ->assertStatus(422);
    }

    public function test_invalid_direction_returns_422(): void
    {
        $this->getJson('/api/jobs?sort=salary&direction=xyz')
            ->assertStatus(422);
    }

    public function test_sql_injection_attempt_returns_422(): void
    {
        $this->getJson('/api/jobs?sort=' . urlencode('salary; DROP TABLE job_listings; --'))
            ->assertStatus(422);
    }

    public function test_ties_are_ordered_by_id(): void
    {
        $first = JobListing::create(['title' => 'Role A', 'city' => 'NYC', 'type' => 'full-time', 'salary' => 100000]);
        $second = JobListing::create(['title' => 'Role B', 'city' => 'NYC', 'type' => 'full-time', 'salary' => 100000]);
        $third = JobListing::create(['title' => 'Role C', 'city' => 'NYC', 'type' => 'full-time', 'salary' => 100000]);

        $response = $this->getJson('/api/jobs?sort=salary&direction=desc');
        $response->assertStatus(200);

        $this->assertSame([$first->id, $second->id, $third->id], array_column($response->json(), 'id'));
    }
}

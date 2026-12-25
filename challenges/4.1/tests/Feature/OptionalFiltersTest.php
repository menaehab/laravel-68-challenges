<?php

namespace Tests\Feature;

use App\Models\JobListing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OptionalFiltersTest extends TestCase
{
    use RefreshDatabase;

    private function seedJobs(): void
    {
        JobListing::create(['title' => 'Backend Engineer', 'city' => 'Berlin', 'type' => 'full-time', 'salary' => 80000]);
        JobListing::create(['title' => 'Frontend Contractor', 'city' => 'Berlin', 'type' => 'contract', 'salary' => 60000]);
        JobListing::create(['title' => 'Data Analyst', 'city' => 'London', 'type' => 'full-time', 'salary' => 70000]);
        JobListing::create(['title' => 'Unpaid Intern', 'city' => 'London', 'type' => 'internship', 'salary' => 0]);
        JobListing::create(['title' => 'Volunteer', 'city' => 'Paris', 'type' => 'part-time', 'salary' => null]);
    }

    public function test_no_filters_returns_everything(): void
    {
        $this->seedJobs();

        $this->getJson('/api/jobs')
            ->assertStatus(200)
            ->assertJsonCount(5);
    }

    public function test_each_filter_works_alone(): void
    {
        $this->seedJobs();

        $this->getJson('/api/jobs?city=Berlin')
            ->assertStatus(200)
            ->assertJsonCount(2);

        $this->getJson('/api/jobs?type=full-time')
            ->assertStatus(200)
            ->assertJsonCount(2);

        $this->getJson('/api/jobs?min_salary=70000')
            ->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_filters_combine_with_and(): void
    {
        $this->seedJobs();

        $this->getJson('/api/jobs?city=Berlin&type=full-time&min_salary=75000')
            ->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['title' => 'Backend Engineer']);
    }

    public function test_min_salary_zero_counts_as_a_filter(): void
    {
        $this->seedJobs();

        $response = $this->getJson('/api/jobs?min_salary=0');

        $response->assertStatus(200)
            ->assertJsonCount(4);

        $titles = array_column($response->json(), 'title');
        $this->assertNotContains('Volunteer', $titles);
        $this->assertContains('Unpaid Intern', $titles);
    }

    public function test_empty_values_are_ignored(): void
    {
        $this->seedJobs();

        $this->getJson('/api/jobs?city=&type=&min_salary=')
            ->assertStatus(200)
            ->assertJsonCount(5);
    }
}

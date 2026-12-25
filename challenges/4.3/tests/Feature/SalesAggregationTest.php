<?php

namespace Tests\Feature;

use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SalesAggregationTest extends TestCase
{
    use RefreshDatabase;

    public function test_figures_match_known_data_and_run_in_one_query(): void
    {
        Sale::create(['branch' => 'North', 'amount' => 100.00, 'sold_at' => '2025-03-01 10:00:00']);
        Sale::create(['branch' => 'North', 'amount' => 200.00, 'sold_at' => '2025-03-15 12:00:00']);
        Sale::create(['branch' => 'North', 'amount' => 300.00, 'sold_at' => '2025-03-20 15:00:00']);
        Sale::create(['branch' => 'South', 'amount' => 50.00, 'sold_at' => '2025-03-10 09:00:00']);
        Sale::create(['branch' => 'South', 'amount' => 150.00, 'sold_at' => '2025-03-12 11:00:00']);
        // Outside range
        Sale::create(['branch' => 'North', 'amount' => 999.00, 'sold_at' => '2025-04-01 00:00:00']);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->getJson('/api/reports/sales?from=2025-03-01&to=2025-03-31');

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $response->assertStatus(200)
            ->assertJsonCount(2);

        $this->assertCount(1, $queries, 'Expected the sales report to execute in a single SQL query.');

        $byBranch = collect($response->json())->keyBy('branch');

        $this->assertEquals(3, $byBranch['North']['count']);
        $this->assertEquals(600.00, (float) $byBranch['North']['total']);
        $this->assertEquals(200.00, (float) $byBranch['North']['average']);
        $this->assertEquals(300.00, (float) $byBranch['North']['largest']);

        $this->assertEquals(2, $byBranch['South']['count']);
        $this->assertEquals(200.00, (float) $byBranch['South']['total']);
        $this->assertEquals(100.00, (float) $byBranch['South']['average']);
        $this->assertEquals(150.00, (float) $byBranch['South']['largest']);
    }

    public function test_end_date_includes_its_whole_day(): void
    {
        Sale::create(['branch' => 'East', 'amount' => 75.00, 'sold_at' => '2025-03-31 23:59:59']);

        $response = $this->getJson('/api/reports/sales?from=2025-03-01&to=2025-03-31');

        $response->assertStatus(200)
            ->assertJsonCount(1);

        $row = $response->json()[0];
        $this->assertSame('East', $row['branch']);
        $this->assertEquals(1, $row['count']);
        $this->assertEquals(75.00, (float) $row['total']);
    }

    public function test_from_after_to_returns_422(): void
    {
        $this->getJson('/api/reports/sales?from=2025-04-10&to=2025-04-01')
            ->assertStatus(422);
    }

    public function test_period_without_data_returns_empty_list(): void
    {
        Sale::create(['branch' => 'West', 'amount' => 100.00, 'sold_at' => '2025-01-15 12:00:00']);

        $response = $this->getJson('/api/reports/sales?from=2025-06-01&to=2025-06-30');

        $response->assertStatus(200);
        $this->assertSame([], $response->json());
    }
}
